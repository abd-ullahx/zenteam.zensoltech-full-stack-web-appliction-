<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\ProjectTeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = today();
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        
        // 1. Projects managed by this user (Excluding Archived)
        // Projects created by user OR where user is assigned as manager
        $managedProjectIds = ProjectTeamMember::where('user_id', $user->id)
            ->where('role', 'manager')
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('created_by', $user->id)->pluck('id')->toArray();
        
        $allProjectIds = array_unique(array_merge($managedProjectIds, $createdProjectIds));
        
        $managedProjects = Project::whereIn('id', $allProjectIds)
            ->where('status', '!=', 'archived')
            ->paginate(15);
        
        // 2. Team Member Identification
        $teamMemberIds = ProjectTeamMember::whereIn('project_id', $allProjectIds)
            ->pluck('user_id')
            ->unique()
            ->values();
            
        $totalTeamMembers = $teamMemberIds->count();

        // 3. Attendance Metrics (Team-wide)
        $attendanceStats = [
            'present_today' => Attendance::whereIn('user_id', $teamMemberIds)->whereDate('date', $today)->whereNotNull('check_in')->count(),
            'late_today' => Attendance::whereIn('user_id', $teamMemberIds)->whereDate('date', $today)->late()->count(),
            'absent_today' => $totalTeamMembers - Attendance::whereIn('user_id', $teamMemberIds)->whereDate('date', $today)->whereNotNull('check_in')->count(),
            'avg_check_in_time' => Attendance::whereIn('user_id', $teamMemberIds)
                ->whereMonth('date', now()->month)
                ->whereNotNull('check_in')
                ->get()
                ->avg(function($att) {
                    return $att->check_in->hour * 3600 + $att->check_in->minute * 60 + $att->check_in->second;
                }),
        ];
        
        // Convert seconds back to time format
        if ($attendanceStats['avg_check_in_time']) {
            $hours = floor($attendanceStats['avg_check_in_time'] / 3600);
            $minutes = floor(($attendanceStats['avg_check_in_time'] % 3600) / 60);
            $attendanceStats['avg_check_in_formatted'] = sprintf('%02d:%02d AM', $hours, $minutes);
        } else {
            $attendanceStats['avg_check_in_formatted'] = 'N/A';
        }

        // 4. Leave Metrics (Team-wide)
        $leaveStats = [
            'pending_requests' => LeaveRequest::whereIn('user_id', $teamMemberIds)->where('status', 'pending')->count(),
            'approved_this_month' => LeaveRequest::whereIn('user_id', $teamMemberIds)
                ->where('status', 'approved')
                ->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                ->sum('days_requested'),
            'on_leave_today' => LeaveRequest::whereIn('user_id', $teamMemberIds)
                ->where('status', 'approved')
                ->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->count(),
        ];

        // 5. Project Timeline Metrics
        $projectsEndingSoon = $managedProjects->where('end_date', '>=', $today)
            ->where('end_date', '<=', now()->addDays(14))
            ->where('status', 'active');

        // 6. Project Status distribution (Excluding Archived)
        $statusStats = $managedProjects->groupBy('status')->map->count();

        return view('Project_Manager.report', compact(
            'managedProjects',
            'totalTeamMembers',
            'attendanceStats',
            'leaveStats',
            'projectsEndingSoon',
            'statusStats'
        ));
    }

    public function export()
    {
        $user = auth()->user();
        $today = today();
        
        $managedProjectIds = ProjectTeamMember::where('user_id', $user->id)
            ->where('role', 'manager')
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('created_by', $user->id)->pluck('id')->toArray();
        $allProjectIds = array_unique(array_merge($managedProjectIds, $createdProjectIds));
        
        $managedProjects = Project::whereIn('id', $allProjectIds)
            ->where('status', '!=', 'archived')
            ->get();

        $teamMemberIds = ProjectTeamMember::whereIn('project_id', $allProjectIds)
            ->pluck('user_id')
            ->unique()
            ->values();
            
        $totalTeamMembers = $teamMemberIds->count();

        $filename = "Management_Report_" . date('Y-m-d') . ".xls";

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        // XML Spreadsheet 2003 Content
        echo '<?xml version="1.0"?>' . "\n";
        echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
        echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
   <Alignment ss:Vertical="Bottom"/>
   <Borders/>
   <Font ss:FontName="Calibri" x:Family="Swiss" ss:Size="11" ss:Color="#000000"/>
   <Interior/>
   <NumberFormat/>
   <Protection/>
  </Style>
  <Style ss:ID="Header">
   <Font ss:FontName="Calibri" ss:Size="14" ss:Color="#FFFFFF" ss:Bold="1"/>
   <Interior ss:Color="#4361EE" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="SubHeader">
   <Font ss:FontName="Calibri" ss:Size="12" ss:Color="#000000" ss:Bold="1"/>
   <Interior ss:Color="#E2E8F0" ss:Pattern="Solid"/>
  </Style>
  <Style ss:ID="BoldLabel">
   <Font ss:FontName="Calibri" ss:Bold="1"/>
  </Style>
 </Styles>
 <Worksheet ss:Name="Report">
  <Table>
   <Column ss:Width="200"/>
   <Column ss:Width="100"/>
   <Column ss:Width="100"/>
   <Column ss:Width="100"/>
   <Column ss:Width="80"/>
   
   <Row ss:Height="30">
    <Cell ss:MergeAcross="4" ss:StyleID="Header"><Data ss:Type="String">MANAGEMENT REPORT - ' . date('d M Y') . '</Data></Cell>
   </Row>
   <Row>
    <Cell ss:StyleID="BoldLabel"><Data ss:Type="String">Manager:</Data></Cell>
    <Cell><Data ss:Type="String">' . $user->name . '</Data></Cell>
   </Row>
   <Row><Cell><Data ss:Type="String"></Data></Cell></Row>
   
   <Row>
    <Cell ss:MergeAcross="4" ss:StyleID="SubHeader"><Data ss:Type="String">PROJECT PORTFOLIO</Data></Cell>
   </Row>
   <Row ss:StyleID="BoldLabel">
    <Cell><Data ss:Type="String">Project Name</Data></Cell>
    <Cell><Data ss:Type="String">Status</Data></Cell>
    <Cell><Data ss:Type="String">Start Date</Data></Cell>
    <Cell><Data ss:Type="String">End Date</Data></Cell>
    <Cell><Data ss:Type="String">Team Size</Data></Cell>
   </Row>';

        foreach ($managedProjects as $project) {
            echo '
   <Row>
    <Cell><Data ss:Type="String">' . htmlspecialchars($project->name) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . ucfirst(str_replace('_', ' ', $project->status)) . '</Data></Cell>
    <Cell><Data ss:Type="String">' . $project->start_date->format('Y-m-d') . '</Data></Cell>
    <Cell><Data ss:Type="String">' . $project->end_date->format('Y-m-d') . '</Data></Cell>
    <Cell ss:StyleID="Default"><Data ss:Type="Number">' . $project->getTeamSize() . '</Data></Cell>
   </Row>';
        }

        echo '
   <Row><Cell><Data ss:Type="String"></Data></Cell></Row>
   <Row>
    <Cell ss:MergeAcross="4" ss:StyleID="SubHeader"><Data ss:Type="String">TEAM HEALTH &amp; ATTENDANCE SUMMARY</Data></Cell>
   </Row>';
   
        $presentToday = Attendance::whereIn('user_id', $teamMemberIds)->whereDate('date', $today)->whereNotNull('check_in')->count();
        $lateToday = Attendance::whereIn('user_id', $teamMemberIds)->whereDate('date', $today)->late()->count();
        $absentToday = $totalTeamMembers - $presentToday;
        
        echo '
   <Row>
    <Cell ss:StyleID="BoldLabel"><Data ss:Type="String">Attendance Today</Data></Cell>
    <Cell ss:MergeAcross="3"><Data ss:Type="String">' . $presentToday . ' Present, ' . $lateToday . ' Late, ' . $absentToday . ' Absent</Data></Cell>
   </Row>';
   
        $onLeaveToday = LeaveRequest::whereIn('user_id', $teamMemberIds)
            ->where('status', 'approved')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->count();
        $pendingLeaves = LeaveRequest::whereIn('user_id', $teamMemberIds)->where('status', 'pending')->count();
        
        echo '
   <Row>
    <Cell ss:StyleID="BoldLabel"><Data ss:Type="String">On Leave Today</Data></Cell>
    <Cell ss:MergeAcross="3"><Data ss:Type="Number">' . $onLeaveToday . '</Data></Cell>
   </Row>
   <Row>
    <Cell ss:StyleID="BoldLabel"><Data ss:Type="String">Pending Leave Requests</Data></Cell>
    <Cell ss:MergeAcross="3"><Data ss:Type="Number">' . $pendingLeaves . '</Data></Cell>
   </Row>
  </Table>
 </Worksheet>
</Workbook>';
        exit;
    }
}

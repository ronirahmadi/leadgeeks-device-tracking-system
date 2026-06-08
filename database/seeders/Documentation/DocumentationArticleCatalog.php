<?php

namespace Database\Seeders\Documentation;

use App\Support\DocumentationArticleTemplate;

class DocumentationArticleCatalog
{
    /** @return list<array<string, mixed>> */
    public static function articles(): array
    {
        return array_merge(
            self::gettingStarted(),
            self::superAdmin(),
            self::admin(),
            self::itStaff(),
            self::employee(),
        );
    }

    /** @return list<array<string, mixed>> */
    private static function gettingStarted(): array
    {
        return [
            self::article([
                'category' => 'getting-started',
                'sort_order' => 1,
                'title' => 'Introduction',
                'slug' => 'introduction',
                'excerpt' => 'Learn what the Lead Geeks Asset Management System does and how it helps your organization.',
                'roles' => [],
            ], 'Understand the purpose of the internal asset management platform.', 'Lead Geeks is an internal system for tracking company devices, assignments, maintenance, and employee assets. It provides role-based dashboards so administrators, IT staff, and employees each see the tools they need.', [
                'Sign in with your company credentials at the application URL.',
                'Review the dashboard widgets for a snapshot of devices and activity.',
                'Use the sidebar to explore Assets, People, Reports, and System modules.',
                'Open Documentation Center anytime for guides matched to your role.',
            ], ['Your visible menu items depend on your assigned role and permissions.'], ['Dashboard', 'Documentation Center', 'Profile'], ['Bookmark the login URL and documentation index for quick access.'], ['Assuming you have admin access when you are an employee—check your role first.'], ['Cannot log in: use Forgot password or contact IT.']),

            self::article([
                'category' => 'getting-started',
                'sort_order' => 2,
                'title' => 'Logging In',
                'slug' => 'logging-in',
                'excerpt' => 'How to access the system securely using your company account.',
                'roles' => [],
            ], 'Access the application with your assigned user account.', 'Authentication uses email and password. After login you are redirected to the dashboard based on your role.', [
                'Navigate to the application login page.',
                'Enter your registered email address and password.',
                'Click Sign In. Complete email verification if prompted.',
                'If you forgot your password, click Forgot password and follow the email link.',
            ], ['Never share your password. Log out on shared computers.'], ['Profile', 'Password Management'], ['Use a strong unique password and enable company MFA if available.'], ['Using personal email instead of your registered work email.'], ['Login fails: verify caps lock, reset password, or contact IT.']),

            self::article([
                'category' => 'getting-started',
                'sort_order' => 3,
                'title' => 'Dashboard Navigation',
                'slug' => 'dashboard-navigation',
                'excerpt' => 'Understand the dashboard layout, widgets, and sidebar navigation.',
                'roles' => [],
            ], 'Navigate the main interface efficiently.', 'The dashboard summarizes key metrics—device counts, warranty alerts, recent activity—and the sidebar groups features by module.', [
                'After login, land on the Dashboard home page.',
                'Read summary cards for devices, assignments, and maintenance.',
                'Use the left sidebar: Assets (devices, assignments, maintenance), People, Reports, System.',
                'Click your profile menu for account settings and logout.',
            ], ['Menu items you cannot see are hidden by design based on permissions.'], ['Documentation Center', 'Reports'], ['Start each session from the dashboard to spot urgent warranty or maintenance items.'], ['Ignoring dashboard alerts for expiring warranties.'], ['Missing menu item: ask admin to verify your role permissions.']),

            self::article([
                'category' => 'getting-started',
                'sort_order' => 4,
                'title' => 'Search Features',
                'slug' => 'search-features',
                'excerpt' => 'Find devices, documentation, and FAQs quickly using search.',
                'roles' => [],
            ], 'Locate information across modules using search.', 'List pages and the Documentation Center include search fields. Documentation search returns articles and FAQs grouped by category.', [
                'On Devices or Employees lists, type in the search box to filter rows.',
                'Open System → Documentation and use the documentation search bar.',
                'Enter keywords from titles, categories, or article content.',
                'Review grouped results: Documentation articles and FAQ entries.',
            ], ['Search is case-insensitive and matches partial words.'], ['Documentation Center', 'FAQ'], ['Use asset codes or serial numbers when searching devices.'], ['Searching only the dashboard—use module list pages for inventory search.'], ['No results: try fewer keywords or browse categories in Documentation.']),

            self::article([
                'category' => 'getting-started',
                'sort_order' => 5,
                'title' => 'Notifications',
                'slug' => 'notifications',
                'excerpt' => 'How system alerts and activity updates appear to users.',
                'roles' => [],
            ], 'Stay informed about important system events.', 'Notifications and activity feeds highlight recent changes such as assignments, maintenance updates, and warranty milestones.', [
                'Check the dashboard for summary badges and recent activity widgets.',
                'Review device detail pages for assignment and history timelines.',
                'Administrators may receive additional alerts via reports and audit logs.',
            ], ['Email notifications depend on company configuration; in-app activity is always available on the dashboard.'], ['Activity Logs', 'Dashboard'], ['Review activity weekly if you manage devices or assignments.'], ['Assuming every action sends email—confirm with IT.'], ['Activity not visible: you may lack permission to view that module.']),

            self::article([
                'category' => 'getting-started',
                'sort_order' => 6,
                'title' => 'Profile Management',
                'slug' => 'profile-management',
                'excerpt' => 'Update your account details and view your employee information.',
                'roles' => [],
            ], 'Manage your user profile settings.', 'The Profile page lets you update your name, email, and view account information linked to your employee record.', [
                'Click your user menu and select Profile.',
                'Update your name or email in the profile form and save.',
                'Employees can view linked employee ID and department where applicable.',
            ], ['Some fields may be read-only if managed by HR or administrators.'], ['Password Management', 'Employee Guide'], ['Keep your email current for password reset messages.'], ['Changing email without notifying IT may break SSO integrations.'], ['Cannot save profile: ensure all required fields are valid.']),

            self::article([
                'category' => 'getting-started',
                'sort_order' => 7,
                'title' => 'Password Management',
                'slug' => 'password-management',
                'excerpt' => 'Change your password and recover access if locked out.',
                'roles' => [],
            ], 'Maintain secure credentials for your account.', 'You can change your password while logged in or reset it from the login page if forgotten.', [
                'Go to Profile → Update Password when logged in.',
                'Enter your current password and a new strong password twice.',
                'Save changes and use the new password on next login.',
                'If locked out, use Forgot password on the login screen.',
            ], ['Administrators can reset passwords for users from User Management.'], ['Logging In', 'Profile Management'], ['Use at least 12 characters with mixed case, numbers, and symbols.'], ['Reusing passwords from other websites.'], ['Reset email not received: check spam or contact IT.']),
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function superAdmin(): array
    {
        return [
            self::article(['category' => 'system-administration', 'sort_order' => 1, 'title' => 'System Overview', 'slug' => 'system-overview', 'excerpt' => 'Purpose, core modules, and navigation for super administrators.', 'roles' => ['super-admin']], 'Give super admins a complete picture of the platform.', 'The system centralizes device inventory, people management, assignments, maintenance, reporting, and internal documentation with strict RBAC.', ['Review all sidebar modules: Assets, People, Reports, System.', 'Confirm role and permission mappings in Role & Permission Management.', 'Audit active users and documentation coverage quarterly.', 'Use Activity Logs for compliance reviews.'], ['Super admins have full system configuration access—changes affect all users.'], ['User Management', 'Role & Permission Management', 'Activity Logs'], ['Document every configuration change in release notes or internal change log.'], ['Granting super-admin role broadly—limit to trusted platform owners.'], ['Module missing: verify migrations and permission cache were refreshed.']),

            self::article(['category' => 'system-administration', 'sort_order' => 2, 'title' => 'User Management', 'slug' => 'user-management', 'excerpt' => 'Create, edit, deactivate users, and reset passwords.', 'roles' => ['super-admin']], 'Administer user accounts across the organization.', 'User Management controls who can access the system and which Spatie roles they receive.', ['Open System → Users (or Administration → Users).', 'Click Add User, fill name, email, password, and assign roles.', 'Edit users to update details or change roles.', 'Deactivate users who leave the company instead of deleting immediately.', 'Use Reset Password for users who cannot self-recover.'], ['Deactivated users cannot log in but retain audit history.'], ['Role & Permission Management', 'Activity Logs'], ['Provision least-privilege roles; add admin only when required.'], ['Deleting users with active device assignments—deactivate and reassign assets first.'], ['User cannot log in: check active status, role assignment, and email verification.']),

            self::article(['category' => 'system-administration', 'sort_order' => 3, 'title' => 'Role & Permission Management', 'slug' => 'role-permission-management', 'excerpt' => 'Manage roles, permissions, and security best practices.', 'roles' => ['super-admin']], 'Control access through roles and granular permissions.', 'Spatie roles bundle permissions such as devices.manage, assignments.manage, and documentation.publish.', ['Review default roles: super-admin, admin, it-staff, employee.', 'Assign permissions to roles—not directly to users when possible.', 'After permission changes run permission cache refresh if needed.', 'Audit role assignments monthly.'], ['Permission changes take effect on next request for most users.'], ['User Management', 'System Settings'], ['Follow least privilege; separate admin from super-admin duties.'], ['Giving documentation.publish to all staff—limit to content owners.'], ['Permission denied errors: verify role sync and cache.']),

            self::article(['category' => 'system-administration', 'sort_order' => 4, 'title' => 'Documentation Management', 'slug' => 'super-admin-documentation-management', 'excerpt' => 'Create, publish, and restore documentation versions.', 'roles' => ['super-admin']], 'Maintain the internal knowledge base.', 'Super admins oversee documentation quality, role visibility, and version history.', ['Open System → Documentation → Manage Articles.', 'Create articles with rich content and assign target roles.', 'Publish when reviewed; drafts remain hidden from readers.', 'Use Version History to restore prior content after mistakes.'], ['Empty role assignment means visible to all readers with documentation.view.'], ['Documentation Center', 'FAQ Management'], ['Use consistent article structure: purpose, steps, troubleshooting.'], ['Publishing without role tags—may expose admin content to employees.'], ['Article not visible: check status, role mapping, and user role.']),

            self::article(['category' => 'system-administration', 'sort_order' => 5, 'title' => 'Activity Logs', 'slug' => 'activity-logs', 'excerpt' => 'Understand audit trails and how to use logs for compliance.', 'roles' => ['super-admin']], 'Monitor system activity for security and accountability.', 'Activity logs record user actions such as logins, CRUD operations, and configuration changes.', ['Open System → Activity Logs.', 'Filter by user, action, or date range.', 'Export or review entries during incident response.', 'Correlate logs with device history for asset investigations.'], ['Retain logs according to company policy and regulation.'], ['User Management', 'Device History'], ['Review failed login patterns regularly.'], ['Ignoring logs until after an incident—proactive review reduces risk.'], ['Empty log: verify logging middleware and database storage.']),

            self::article(['category' => 'system-administration', 'sort_order' => 6, 'title' => 'System Settings', 'slug' => 'system-settings', 'excerpt' => 'Configure general settings and application behavior.', 'roles' => ['super-admin']], 'Manage global configuration options.', 'System settings control branding, defaults, and integration-related values stored in environment and config.', ['Review .env and config files for mail, database, and app URL settings.', 'Update navigation and feature flags in config where applicable.', 'After changes, clear config cache on production: php artisan config:cache.', 'Communicate downtime for infrastructure maintenance.'], ['Never commit secrets to version control.'], ['Backup & Maintenance Guidelines'], ['Document every production config change.'], ['Editing production .env without backup.'], ['Settings not applying: clear config and application cache.']),

            self::article(['category' => 'system-administration', 'sort_order' => 7, 'title' => 'Release Notes Management', 'slug' => 'release-notes-management', 'excerpt' => 'Publish version history and communicate changes to users.', 'roles' => ['super-admin']], 'Keep users informed about releases.', 'Release notes document versions, features, and fixes visible under System → Release Notes.', ['Open System → Release Notes → Manage.', 'Add version number, title, release date, and HTML content.', 'Publish when deployment completes.', 'Link major changes to updated documentation articles.'], ['Align version numbers with git tags or deployment pipeline.'], ['Documentation Management'], ['Write user-facing summaries, not only developer commit messages.'], ['Skipping release notes for minor security patches users should know about.'], ['Notes not visible: confirm is_published flag.']),

            self::article(['category' => 'system-administration', 'sort_order' => 8, 'title' => 'Backup & Maintenance Guidelines', 'slug' => 'backup-maintenance-guidelines', 'excerpt' => 'Operational guidelines for backups, updates, and system health.', 'roles' => ['super-admin']], 'Protect data and maintain platform reliability.', 'Regular backups and staged updates prevent data loss and downtime.', ['Schedule automated database backups daily.', 'Store backups off-site with encryption.', 'Test restore procedures quarterly.', 'Apply framework security updates in a staging environment first.', 'Run php artisan migrate --force during maintenance windows.'], ['Announce maintenance to users before production deployments.'], ['System Settings', 'Activity Logs'], ['Keep staging data anonymized when possible.'], ['Running migrations without backup.'], ['Restore fails: verify backup integrity and database credentials.']),
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function admin(): array
    {
        return [
            self::article(['category' => 'administration-guide', 'sort_order' => 1, 'title' => 'Dashboard Overview', 'slug' => 'admin-dashboard-overview', 'excerpt' => 'Admin dashboard metrics and daily workflows.', 'roles' => ['admin']], 'Use the admin dashboard for operational oversight.', 'Admins see device totals, warranty alerts, maintenance backlog, and documentation shortcuts.', ['Log in and review dashboard widgets.', 'Click through to Devices, Assignments, or Maintenance from alerts.', 'Use Reports for exports and compliance snapshots.'], ['Dashboard data refreshes on each page load.'], ['Device Management', 'Reports & Exports'], ['Check warranty alerts weekly.'], ['Ignoring maintenance backlog widgets.'], ['Widget empty: verify seed data or permissions.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 2, 'title' => 'Device Management', 'slug' => 'admin-device-management', 'excerpt' => 'Create, edit, delete, and restore devices.', 'roles' => ['admin']], 'Maintain accurate device inventory.', 'The Devices module is the source of truth for all company assets.', ['Go to Assets → Devices → Add Device.', 'Fill asset code, type, status, serial, and purchase details.', 'Edit devices to update location, status, or assignment metadata.', 'Soft-delete obsolete devices; restore from deleted view if needed.'], ['Asset codes should be unique.'], ['Device Status Management', 'Assignment Management'], ['Always record serial numbers and warranty dates.'], ['Deleting devices with open maintenance tickets—close tickets first.'], ['Duplicate asset code: search existing inventory before creating.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 3, 'title' => 'Device Status Management', 'slug' => 'device-status-management', 'excerpt' => 'Configure and apply device statuses across inventory.', 'roles' => ['admin']], 'Keep status values consistent for reporting.', 'Statuses like Available, Assigned, In Repair, and Retired drive filters and dashboards.', ['Open Assets → Device Statuses.', 'Create or edit statuses with name, color, and sort order.', 'Apply statuses on device forms or via bulk actions on the device list.'], ['Status changes may affect assignment eligibility.'], ['Device Management', 'Bulk Actions'], ['Use Retired only after decommissioning and data wipe confirmation.'], ['Setting Assigned without an active assignment record.'], ['Bulk update failed: verify selected devices and permissions.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 4, 'title' => 'Device Type Management', 'slug' => 'device-type-management', 'excerpt' => 'Manage laptop, monitor, and other device categories.', 'roles' => ['admin']], 'Organize inventory by device type.', 'Types group assets for filtering, reporting, and procurement planning.', ['Navigate to Assets → Device Types.', 'Add types with name, slug, and description.', 'Assign types when creating or editing devices.'], ['Types are referenced by existing devices—delete carefully.'], ['Device Management'], ['Align types with finance asset categories.'], ['Creating duplicate types with similar names.'], ['Cannot delete type: reassign devices first.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 5, 'title' => 'Employee Management', 'slug' => 'employee-management', 'excerpt' => 'Add, edit, and deactivate employees.', 'roles' => ['admin']], 'Maintain employee records linked to users and assignments.', 'Employees connect people data to device assignments and user accounts.', ['Open People → Employees → Add Employee.', 'Enter employee ID, department, and contact details.', 'Link or create user accounts with appropriate roles.', 'Deactivate employees who leave; return devices first.'], ['Deactivation blocks login for linked users.'], ['Department Management', 'Assignment Management'], ['Keep employee IDs consistent with HR systems.'], ['Deactivating before collecting company devices.'], ['User still active: check linked user record status.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 6, 'title' => 'Department Management', 'slug' => 'department-management', 'excerpt' => 'Create and organize company departments.', 'roles' => ['admin']], 'Structure employees and reporting by department.', 'Departments appear on employee profiles and optional device filters.', ['Go to People → Departments.', 'Add department name and description.', 'Assign departments on employee forms.', 'Edit or merge departments when org structure changes.'], ['Historical reports may still reference old department names.'], ['Employee Management', 'Reports & Exports'], ['Use clear naming aligned with HR org chart.'], ['Deleting departments with active employees.'], ['Department not in list: refresh page or check permissions.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 7, 'title' => 'Assignment Management', 'slug' => 'admin-assignment-management', 'excerpt' => 'Assign, transfer, and return devices to employees.', 'roles' => ['admin']], 'Track custody of assets through assignments.', 'Assignments link devices to employees with dates and history.', ['Open Assets → Assignments.', 'Create assignment: select device and employee.', 'Transfer by returning then reassigning, or use transfer workflow if available.', 'Return devices when employees leave or upgrade hardware.'], ['A device should have only one active assignment.'], ['Device Management', 'Employee Management'], ['Record assignment dates for audit compliance.'], ['Assigning devices already marked In Repair.'], ['Assignment blocked: verify device status is Available.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 8, 'title' => 'Maintenance Management', 'slug' => 'admin-maintenance-management', 'excerpt' => 'Oversee maintenance tickets and repair workflows.', 'roles' => ['admin']], 'Coordinate repairs and service providers.', 'Maintenance tickets track issues from report to resolution.', ['Open Assets → Maintenance.', 'Create tickets with device, issue description, and priority.', 'Assign technicians and update status through the workflow.', 'Close tickets when repair is verified.'], ['Link tickets to warranty claims when applicable.'], ['Warranty Monitoring', 'Device Status Management'], ['Set realistic due dates for SLA tracking.'], ['Closing tickets without updating device status.'], ['Ticket stuck: check assigned technician and permissions.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 9, 'title' => 'Warranty Monitoring', 'slug' => 'warranty-monitoring', 'excerpt' => 'Track warranty expiration and plan replacements.', 'roles' => ['admin']], 'Avoid unexpected repair costs with proactive warranty tracking.', 'Warranty dates on devices feed dashboard alerts and warranty reports.', ['Ensure purchase and warranty end dates are set on devices.', 'Review dashboard warranty widget regularly.', 'Open Reports → Warranty for full export.', 'Plan procurement before warranties expire.'], ['Warranty monitoring requires accurate purchase data.'], ['Device Management', 'Reports & Exports'], ['Update warranty after extensions or renewals.'], ['Leaving warranty fields blank on new purchases.'], ['Alert missing: verify warranty_end date is in the future window.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 10, 'title' => 'Reports & Exports', 'slug' => 'reports-and-exports', 'excerpt' => 'Generate device, assignment, and warranty reports.', 'roles' => ['admin']], 'Export data for finance, audit, and planning.', 'Reports module provides filtered CSV exports and summary views.', ['Open Reports from the sidebar.', 'Choose report type: devices, assignments, warranty, history.', 'Apply filters for department, status, or date.', 'Export CSV and share with stakeholders.'], ['Large exports may take time—avoid double-clicking export.'], ['Device Management', 'Warranty Monitoring'], ['Schedule monthly inventory reconciliation exports.'], ['Exporting unfiltered full database for casual review—apply filters.'], ['Export empty: broaden filters or check permissions.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 11, 'title' => 'FAQ Management', 'slug' => 'faq-management', 'excerpt' => 'Create and publish frequently asked questions.', 'roles' => ['admin']], 'Maintain self-service answers for common questions.', 'FAQs appear in the FAQ module and documentation search results.', ['Go to System → FAQ → Manage.', 'Add question and rich-text answer.', 'Set sort order and publish status.', 'Review search analytics informally via user feedback.'], ['Published FAQs are visible to all authenticated users.'], ['Documentation Management'], ['Keep answers concise with links to full articles.'], ['Duplicating documentation paragraphs—link instead.'], ['FAQ not in search: confirm published status.']),

            self::article(['category' => 'administration-guide', 'sort_order' => 12, 'title' => 'Documentation Management', 'slug' => 'admin-documentation-management', 'excerpt' => 'Create and publish role-based documentation articles.', 'roles' => ['admin']], 'Grow the internal knowledge base for your team.', 'Admins with documentation permissions can author guides for specific roles.', ['Open System → Documentation → Manage Articles.', 'Create article, select category, assign roles.', 'Use headings for table of contents (Purpose, Overview, Steps, etc.).', 'Publish when content is reviewed.'], ['Assign roles so employees only see relevant guides.'], ['FAQ Management', 'Documentation Center'], ['Update articles when workflows change.'], ['Leaving articles in draft after feature launch.'], ['Readers see old content: check version history and republish.']),
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function itStaff(): array
    {
        return [
            self::article(['category' => 'it-operations-guide', 'sort_order' => 1, 'title' => 'Dashboard Overview', 'slug' => 'it-dashboard-overview', 'excerpt' => 'IT staff dashboard and priority workflows.', 'roles' => ['it-staff']], 'Start each shift from the IT operations dashboard.', 'IT staff focus on assignments, maintenance tickets, and device status changes.', ['Review open maintenance and devices needing attention.', 'Check warranty alerts for field replacements.', 'Use quick links to Assignments and Maintenance modules.'], ['IT permissions may not include user administration.'], ['Device Assignment Workflow', 'Maintenance Ticket Management'], ['Triage maintenance tickets by priority daily.'], ['Skipping dashboard review—miss urgent tickets.'], ['Missing module: request permission from admin.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 2, 'title' => 'Device Assignment Workflow', 'slug' => 'device-assignment-workflow', 'excerpt' => 'Assign, transfer, and return devices.', 'roles' => ['it-staff']], 'Execute device custody changes accurately.', 'Proper assignment workflow ensures audit trail and correct device status.', ['Open Assets → Assignments → New Assignment.', 'Select available device and employee; confirm dates.', 'For transfers, return from current employee then assign to new.', 'Update device status to Assigned or Available as appropriate.'], ['Verify physical condition before handing over hardware.'], ['Assignment Management', 'Updating Device Status'], ['Capture employee signature on paper handoff forms if required by policy.'], ['Assigning without checking warranty or repair status.'], ['Device not available: check active assignment and status.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 3, 'title' => 'Device Maintenance Workflow', 'slug' => 'device-maintenance-workflow', 'excerpt' => 'End-to-end repair and service workflow.', 'roles' => ['it-staff']], 'Process repairs from intake to completion.', 'Maintenance workflow coordinates diagnostics, vendor repair, and return to service.', ['Create maintenance ticket when issue is reported.', 'Set device status to In Repair.', 'Update ticket as work progresses.', 'On completion, set device to Available or reassign, and close ticket.'], ['Document parts used and vendor RMA numbers in ticket notes.'], ['Maintenance Ticket Management', 'Updating Device Status'], ['Test device before closing ticket.'], ['Closing ticket while device still malfunctioning.'], ['Cannot set In Repair: verify permissions and device record.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 4, 'title' => 'Maintenance Ticket Management', 'slug' => 'maintenance-ticket-management', 'excerpt' => 'Create, update, and close maintenance tickets.', 'roles' => ['it-staff']], 'Track individual repair cases.', 'Tickets store issue details, status, assignee, and resolution notes.', ['Go to Assets → Maintenance.', 'Filter by Open or In Progress.', 'Open ticket, add notes, change status via actions.', 'Close with resolution summary.'], ['High-priority tickets should be escalated same day.'], ['Device Maintenance Workflow'], ['Use consistent status transitions for reporting.'], ['Creating duplicate tickets for the same issue.'], ['Status buttons missing: refresh or check role permissions.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 5, 'title' => 'Device Inspection Process', 'slug' => 'device-inspection-process', 'excerpt' => 'Inspect devices during handoff and return.', 'roles' => ['it-staff']], 'Standardize physical device inspections.', 'Inspections during assign and return prevent disputes and identify damage early.', ['On assignment: verify serial, cosmetic condition, and accessories.', 'On return: check for damage, wipe data per policy, update status.', 'Record findings in assignment notes or maintenance ticket if needed.'], ['Follow company data wipe standards before reissuing returned devices.'], ['Asset Verification Process', 'Device Assignment Workflow'], ['Use a checklist template for each device type.'], ['Skipping inspection on quick handoffs.'], ['Dispute on condition: refer to assignment history and notes.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 6, 'title' => 'Warranty Tracking', 'slug' => 'it-warranty-tracking', 'excerpt' => 'Use warranty data for repairs and replacements.', 'roles' => ['it-staff']], 'Leverage warranty coverage during repairs.', 'Warranty end dates determine whether to repair in-house or use manufacturer service.', ['Open device detail and review warranty fields.', 'Before repair, check if warranty is active.', 'File vendor claim if covered; otherwise proceed with internal maintenance ticket.', 'Update device notes with RMA or case numbers.'], ['Expired warranty repairs may require manager approval.'], ['Warranty Monitoring', 'Maintenance Ticket Management'], ['Record warranty lookup date in ticket notes.'], ['Assuming warranty without checking dates in system.'], ['Warranty date wrong: ask admin to correct purchase records.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 7, 'title' => 'Asset Verification Process', 'slug' => 'asset-verification-process', 'excerpt' => 'Periodic physical inventory verification.', 'roles' => ['it-staff']], 'Reconcile physical assets with system records.', 'Regular verification catches missing or unregistered devices.', ['Export device list for a location or department.', 'Physically scan or check each asset tag.', 'Update location, status, or assignment in the system.', 'Escalate missing assets to admin and security.'], ['Schedule verifications quarterly or per policy.'], ['Reports & Exports', 'Device Inspection Process'], ['Use asset codes on physical labels matching system records.'], ['Updating system without physical verification.'], ['Device not found: mark for investigation; do not delete immediately.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 8, 'title' => 'Updating Device Status', 'slug' => 'updating-device-status', 'excerpt' => 'Change device status during operations.', 'roles' => ['it-staff']], 'Reflect real-world state in inventory.', 'Status updates keep assignments and maintenance aligned with reality.', ['Open device from Assets → Devices.', 'Edit device or use list quick actions / bulk status.', 'Choose appropriate status: Available, Assigned, In Repair, Retired.', 'Save and confirm dashboard reflects change.'], ['Status should match assignment and maintenance state.'], ['Device Management', 'Device Maintenance Workflow'], ['Change status in same session as assignment updates.'], ['Setting Available while device is still assigned.'], ['Bulk status failed: ensure devices are selected and not deleted.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 9, 'title' => 'Viewing Device History', 'slug' => 'viewing-device-history', 'excerpt' => 'Audit assignments, changes, and events for a device.', 'roles' => ['it-staff']], 'Investigate asset lifecycle events.', 'Device history shows who had the device and what changed over time.', ['Open device detail page and scroll to history section.', 'Or use Reports → Device History with filters.', 'Review assignments, status changes, and maintenance links.', 'Export if needed for incident reports.'], ['History relies on users performing actions in the system—avoid offline-only changes.'], ['Reports & Exports', 'Assignment Management'], ['Add notes on device record for events not auto-logged.'], ['Expecting history for changes made before system adoption.'], ['History empty: verify logging and device ID.']),

            self::article(['category' => 'it-operations-guide', 'sort_order' => 10, 'title' => 'Troubleshooting Procedures', 'slug' => 'it-troubleshooting-procedures', 'excerpt' => 'Standard IT troubleshooting for asset system issues.', 'roles' => ['it-staff']], 'Resolve common platform and hardware issues.', 'Combine system knowledge with hardware diagnostics for efficient support.', ['Reproduce user issue; check permissions and role.', 'For hardware: inspect device, check maintenance history.', 'Create maintenance ticket if needed.', 'Escalate to admin for permission or config issues.', 'Document resolution in ticket and notify employee.'], ['Clear browser cache for UI display issues.'], ['Maintenance Ticket Management', 'Contacting IT Support'], ['Follow least-time-to-fix: quick resets before deep diagnostics.'], ['Changing production data without documenting in tickets.'], ['Permission denied: admin must adjust role—not a device fault.']),
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function employee(): array
    {
        return [
            self::article(['category' => 'employee-guide', 'sort_order' => 1, 'title' => 'Welcome Guide', 'slug' => 'welcome-guide', 'excerpt' => 'Welcome to the company asset portal for employees.', 'roles' => ['employee']], 'Orient new employees to the asset system.', 'As an employee you can view assigned devices, understand statuses, and learn how to report issues.', ['Log in with credentials provided by HR or IT.', 'Open your Profile to confirm your employee details.', 'Read Viewing Assigned Devices to find your hardware.', 'Review Company Asset Responsibilities and Security Best Practices.'], ['You typically cannot assign devices to others.'], ['Viewing Assigned Devices', 'Contacting IT Support'], ['Read FAQ for quick answers.'], ['Attempting admin actions—request IT for changes.'], ['No devices listed: contact IT if you received hardware.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 2, 'title' => 'Viewing Assigned Devices', 'slug' => 'viewing-assigned-devices', 'excerpt' => 'Find devices currently assigned to you.', 'roles' => ['employee']], 'See which company assets are under your care.', 'Assigned devices appear on your employee profile and in filtered device views if permitted.', ['Go to Profile or People → your employee record.', 'Review the Assigned Devices section.', 'Note asset code, serial number, and warranty dates.', 'Click device name for more detail if available.'], ['Only active assignments appear.'], ['Understanding Device Status', 'Company Asset Responsibilities'], ['Verify listed devices match what you physically have.'], ['Ignoring unlisted device you possess—report to IT.'], ['Empty list but have laptop: open ticket with IT.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 3, 'title' => 'Understanding Device Status', 'slug' => 'understanding-device-status', 'excerpt' => 'What statuses mean on your assigned devices.', 'roles' => ['employee']], 'Interpret device status labels.', 'Statuses communicate whether a device is in use, available, under repair, or retired.', ['Assigned: device is checked out to an employee.', 'Available: in inventory, not assigned.', 'In Repair: do not use; IT is servicing it.', 'Retired: decommissioned; should not be in use.'], ['Your assigned device should normally show Assigned.'], ['Viewing Assigned Devices', 'Reporting Device Problems'], ['Report status mismatches to IT.'], ['Using a device marked In Repair or Retired.'], ['Status seems wrong: contact IT with asset code.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 4, 'title' => 'Returning Company Devices', 'slug' => 'returning-company-devices', 'excerpt' => 'How to return laptops and equipment when leaving or upgrading.', 'roles' => ['employee']], 'Return hardware properly at offboarding or refresh.', 'Returns protect company data and update inventory for the next user.', ['Notify IT before your last day or upgrade.', 'Back up personal files; do not wipe without IT instruction.', 'Hand device, charger, and accessories to IT.', 'IT will process return in the system—you may confirm assignment ended on your profile.'], ['Late returns may affect offboarding clearance.'], ['Company Asset Responsibilities', 'Contacting IT Support'], ['Return all accessories listed on assignment.'], ['Leaving device at desk without check-in.'], ['Still showing assigned after return: ask IT to complete return record.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 5, 'title' => 'Reporting Device Problems', 'slug' => 'reporting-device-problems', 'excerpt' => 'Report broken or malfunctioning equipment.', 'roles' => ['employee']], 'Get help when hardware or software fails.', 'Prompt reporting reduces downtime and creates a maintenance record.', ['Note asset code and symptoms (error messages, physical damage).', 'Contact IT via helpdesk or email per company policy.', 'IT may create a maintenance ticket on your behalf.', 'Do not attempt unauthorized repairs on company hardware.'], ['Include whether the issue blocks your work for priority.'], ['Maintenance Request Process', 'Contacting IT Support'], ['Reboot once and note if problem persists before escalating.'], ['Continuing to use damaged devices unsafely.'], ['No response: follow escalation path in Contacting IT Support.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 6, 'title' => 'Maintenance Request Process', 'slug' => 'maintenance-request-process', 'excerpt' => 'What happens after you request device repair.', 'roles' => ['employee']], 'Understand the maintenance lifecycle from your perspective.', 'After you report an issue, IT tracks progress through maintenance tickets.', ['You report the issue to IT with asset details.', 'IT creates a ticket and may set device to In Repair.', 'You may receive a loaner device per policy.', 'When fixed, IT closes ticket and notifies you.', 'Confirm device works before closing conversation with IT.'], ['Ticket status is updated by IT staff—not employees.'], ['Reporting Device Problems', 'Troubleshooting Procedures'], ['Keep ticket reference if provided.'], ['Expecting instant repair for non-critical issues.'], ['Ticket closed but issue remains: reply to IT immediately.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 7, 'title' => 'Frequently Asked Questions', 'slug' => 'employee-frequently-asked-questions', 'excerpt' => 'Quick answers to common employee questions.', 'roles' => ['employee']], 'Find answers without waiting for IT.', 'The FAQ module covers passwords, assignments, returns, and more.', ['Open System → FAQ from the sidebar.', 'Browse questions or use search on Documentation page.', 'Follow links in answers for detailed guides.'], ['FAQs complement but do not replace IT for urgent issues.'], ['Documentation Center', 'Contacting IT Support'], ['Search FAQ before emailing IT for common topics.'], ['Relying on outdated external wiki—use in-app FAQ.'], ['FAQ missing topic: suggest addition to admin.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 8, 'title' => 'Company Asset Responsibilities', 'slug' => 'company-asset-responsibilities', 'excerpt' => 'Your responsibilities when using company devices.', 'roles' => ['employee']], 'Understand custody and care expectations.', 'Employees are responsible for reasonable care, security, and prompt reporting of issues.', ['Use company devices primarily for work purposes per policy.', 'Protect devices from theft, loss, and physical damage.', 'Do not install unauthorized software.', 'Report loss or theft to IT and security immediately.'], ['You may be liable per company policy for negligent damage or loss.'], ['Security Best Practices', 'Returning Company Devices'], ['Use carrying case for laptops during commute.'], ['Sharing login credentials with colleagues.'], ['Lost device: report within 1 hour per security policy.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 9, 'title' => 'Security Best Practices', 'slug' => 'employee-security-best-practices', 'excerpt' => 'Keep company data and devices secure.', 'roles' => ['employee']], 'Follow security guidelines on company hardware.', 'Good habits protect company and personal data on managed devices.', ['Lock screen when away from desk.', 'Use company VPN on public Wi-Fi if required.', 'Enable disk encryption if IT has not already.', 'Do not leave devices visible in vehicles.', 'Report phishing and suspicious activity to security.'], ['Comply with company acceptable use policy.'], ['Password Management', 'Company Asset Responsibilities'], ['Apply OS updates when IT schedules them.'], ['Storing passwords on sticky notes on laptop.'], ['Suspected breach: disconnect from network and call security.']),

            self::article(['category' => 'employee-guide', 'sort_order' => 10, 'title' => 'Contacting IT Support', 'slug' => 'contacting-it-support', 'excerpt' => 'How to reach IT for asset and access issues.', 'roles' => ['employee']], 'Get help from the IT team efficiently.', 'Providing complete information speeds up resolution.', ['Use official helpdesk email, portal, or phone per employee handbook.', 'Include your name, employee ID, asset code, and issue description.', 'Attach screenshots for software errors when possible.', 'For urgent outages, use the priority channel if available.'], ['IT hours and SLA vary by organization—check internal policy.'], ['Reporting Device Problems', 'Maintenance Request Process'], ['One ticket per issue avoids confusion.'], ['Vague subject lines like “laptop broken” without details.'], ['No reply within SLA: escalate to your manager or IT lead.']),
        ];
    }

    /**
     * @param  array<string, mixed>  $meta
     * @param  list<string>  $steps
     * @param  list<string>  $importantNotes
     * @param  list<string>  $relatedFeatures
     * @param  list<string>  $bestPractices
     * @param  list<string>  $commonMistakes
     * @param  list<string>  $troubleshooting
     * @return array<string, mixed>
     */
    private static function article(
        array $meta,
        string $purpose,
        string $overview,
        array $steps,
        array $importantNotes = [],
        array $relatedFeatures = [],
        array $bestPractices = [],
        array $commonMistakes = [],
        array $troubleshooting = [],
    ): array {
        $meta['content'] = DocumentationArticleTemplate::build(
            $purpose,
            $overview,
            $steps,
            $importantNotes,
            $relatedFeatures,
            $bestPractices,
            $commonMistakes,
            $troubleshooting,
        );

        return $meta;
    }
}

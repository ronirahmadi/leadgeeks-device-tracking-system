<?php

namespace Database\Seeders\Documentation;

class FaqCatalog
{
    /** @return list<array{question: string, answer: string}> */
    public static function entries(): array
    {
        return [
            ['question' => 'How do I find my assigned devices?', 'answer' => '<p>Go to <strong>Assets → Devices</strong> or open your <strong>Employee profile</strong>. Use the assignment filter or view the Assigned Devices section on your profile.</p>'],
            ['question' => 'How do I report a broken device?', 'answer' => '<p>Contact IT or ask your administrator to create a maintenance ticket under <strong>Assets → Maintenance → Create Ticket</strong>. Include the asset code and a description of the issue.</p>'],
            ['question' => 'How do I return a company laptop?', 'answer' => '<p>Notify IT so they can process a device return in <strong>Assets → Assignments</strong>. Do not wipe the device until IT confirms the return is recorded.</p>'],
            ['question' => 'How do I export device reports?', 'answer' => '<p>Users with export permission can open <strong>Assets → Devices</strong>, apply filters, then click <strong>Export CSV</strong>. Additional reports are under <strong>Reports</strong>.</p>'],
            ['question' => 'Who can assign devices?', 'answer' => '<p>Administrators and IT staff with <code>assignments.manage</code> permission can assign, transfer, and return devices.</p>'],
            ['question' => 'How do I update maintenance status?', 'answer' => '<p>Open <strong>Assets → Maintenance</strong>. Authorized staff can change ticket status using the action buttons (e.g. In Progress, Completed).</p>'],
            ['question' => 'How do I reset my password?', 'answer' => '<p>Use <strong>Forgot password</strong> on the login page, or update your password from <strong>Profile → Update Password</strong> when logged in.</p>'],
            ['question' => 'What do device statuses mean?', 'answer' => '<p>Statuses such as Available, Assigned, In Repair, and Retired indicate whether a device can be issued, is in use, under repair, or decommissioned. See the Employee Guide for details.</p>'],
            ['question' => 'How do I search documentation?', 'answer' => '<p>Open <strong>System → Documentation</strong> and use the search bar. Results include articles and FAQs grouped by category.</p>'],
            ['question' => 'Can employees delete devices?', 'answer' => '<p>No. Only users with device delete permissions (typically Admin or IT staff) can remove devices from inventory.</p>'],
            ['question' => 'How do I restore a deleted device?', 'answer' => '<p>On <strong>Assets → Devices</strong>, enable <strong>Show deleted</strong>, then click <strong>Restore</strong> on the device row. Requires restore permission.</p>'],
            ['question' => 'How do I bulk update device status?', 'answer' => '<p>Select devices on the Devices list, choose a status in the bulk toolbar, and click <strong>Apply Status</strong>.</p>'],
            ['question' => 'Where can I see warranty expirations?', 'answer' => '<p>Check the dashboard warranty alert badge or open <strong>Reports → Warranty</strong> for the full warranty report.</p>'],
            ['question' => 'How do I add a new employee?', 'answer' => '<p>Go to <strong>People → Employees → Add Employee</strong>, complete the form, and assign the appropriate role.</p>'],
            ['question' => 'What is the Documentation Center?', 'answer' => '<p>It is the internal knowledge base with role-based guides, FAQs, and release notes for the asset management system.</p>'],
            ['question' => 'How do I publish documentation?', 'answer' => '<p>Admins open <strong>System → Documentation → Manage Articles</strong>, edit an article, set status to Published, and save.</p>'],
            ['question' => 'Why can’t I see certain documentation articles?', 'answer' => '<p>Articles are filtered by your role. You only see guides assigned to your role plus universal Getting Started content.</p>'],
            ['question' => 'How do I view device history?', 'answer' => '<p>Open a device detail page or go to <strong>Reports → Device History</strong> to audit assignments, status changes, and updates.</p>'],
            ['question' => 'How do I contact IT support?', 'answer' => '<p>Use your company IT helpdesk channel. When reporting asset issues, include the asset code, serial number, and a photo if applicable.</p>'],
            ['question' => 'What are release notes?', 'answer' => '<p>Release notes document new features and fixes. View them under <strong>System → Release Notes</strong>.</p>'],
            ['question' => 'How do I manage departments?', 'answer' => '<p>Administrators can create and edit departments under <strong>People → Departments</strong>.</p>'],
            ['question' => 'Can I upload a profile photo?', 'answer' => '<p>Employee records support profile photos when creating or editing an employee (admin action). Photos appear on the employee profile page.</p>'],
        ];
    }
}

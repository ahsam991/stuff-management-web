<?php
// Module definitions driving generic CRUD, navigation and permissions.
return array (
  'organisations' => 
  array (
    'table' => 'organisations',
    'label' => 'Organisations',
    'group' => 'Organisation',
    'permission' => 'organisations',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      1 => 
      array (
        'name' => 'registration_number',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'tax_number',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'address',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'logo_text',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'primary_color',
        'type' => 'color',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'subscription_status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'trial',
          1 => 'active',
          2 => 'suspended',
          3 => 'cancelled',
        ),
      ),
      9 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'email',
      2 => 'phone',
      3 => 'subscription_status',
      4 => 'status',
    ),
  ),
  'companies' => 
  array (
    'table' => 'companies',
    'label' => 'Companies',
    'group' => 'Organisation',
    'permission' => 'companies',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      1 => 
      array (
        'name' => 'registration_number',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'tax_number',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'address',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'logo_text',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'primary_color',
        'type' => 'color',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'working_hours',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'email',
      2 => 'phone',
      3 => 'status',
    ),
  ),
  'branches' => 
  array (
    'table' => 'branches',
    'label' => 'Branches',
    'group' => 'Organisation',
    'permission' => 'branches',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'code',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'address',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'latitude',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
        'help' => 'Decimal degrees, e.g. 51.51354. Used for geofenced clock in/out.',
      ),
      7 => 
      array (
        'name' => 'longitude',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
        'help' => 'Decimal degrees, e.g. -0.13114.',
      ),
      8 => 
      array (
        'name' => 'geofence_radius_m',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
        'help' => 'Allowed distance in metres (25–1000). 120 m recommended indoors.',
      ),
      9 => 
      array (
        'name' => 'geofence_enabled',
        'type' => 'checkbox',
        'required' => false,
        'options' => NULL,
        'help' => 'When on, staff must be inside the radius to clock in/out (GPS + HTTPS required).',
      ),
      10 => 
      array (
        'name' => 'manager_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'users',
      ),
      11 => 
      array (
        'name' => 'opening_time',
        'type' => 'time',
        'required' => false,
        'options' => NULL,
      ),
      12 => 
      array (
        'name' => 'closing_time',
        'type' => 'time',
        'required' => false,
        'options' => NULL,
      ),
      13 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'address',
      3 => 'geofence_radius_m',
      4 => 'geofence_enabled',
      5 => 'status',
    ),
  ),
  'departments' => 
  array (
    'table' => 'departments',
    'label' => 'Departments',
    'group' => 'Organisation',
    'permission' => 'departments',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'code',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'manager_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'users',
      ),
      5 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'branch_id',
      3 => 'status',
    ),
  ),
  'positions' => 
  array (
    'table' => 'positions',
    'label' => 'Job Positions',
    'group' => 'Organisation',
    'permission' => 'positions',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'department_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'departments',
      ),
      2 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'code',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'company_id',
      2 => 'department_id',
      3 => 'status',
    ),
  ),
  'users' => 
  array (
    'table' => 'users',
    'label' => 'Users & Access',
    'group' => 'Admin',
    'permission' => 'users',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      1 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'password',
        'type' => 'password',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'employees',
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
          2 => 'suspended',
        ),
      ),
      6 => 
      array (
        'name' => 'must_change_password',
        'type' => 'checkbox',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'email',
      2 => 'phone',
      3 => 'status',
      4 => 'last_login_at',
    ),
  ),
  'roles' => 
  array (
    'table' => 'roles',
    'label' => 'Roles',
    'group' => 'Admin',
    'permission' => 'roles',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      1 => 
      array (
        'name' => 'slug',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'slug',
      2 => 'status',
    ),
  ),
  'employees' => 
  array (
    'table' => 'employees',
    'label' => 'Employees',
    'group' => 'People',
    'permission' => 'employees',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'department_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'departments',
      ),
      3 => 
      array (
        'name' => 'position_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'positions',
      ),
      4 => 
      array (
        'name' => 'employee_code',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'first_name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'last_name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'date_of_birth',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'gender',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => '',
          1 => 'female',
          2 => 'male',
          3 => 'other',
          4 => 'prefer_not_to_say',
        ),
      ),
      9 => 
      array (
        'name' => 'nationality',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      10 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      11 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      12 => 
      array (
        'name' => 'address',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      13 => 
      array (
        'name' => 'employee_type',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'full_time',
          1 => 'part_time',
          2 => 'temporary',
          3 => 'permanent',
          4 => 'contract',
          5 => 'casual',
          6 => 'seasonal',
          7 => 'freelancer',
        ),
      ),
      14 => 
      array (
        'name' => 'employment_type',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      15 => 
      array (
        'name' => 'employment_status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'probation',
          2 => 'on_leave',
          3 => 'suspended',
          4 => 'left',
        ),
      ),
      16 => 
      array (
        'name' => 'joining_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      17 => 
      array (
        'name' => 'leaving_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      18 => 
      array (
        'name' => 'reporting_manager_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'employees',
      ),
      19 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_code',
      1 => 'first_name',
      2 => 'last_name',
      3 => 'company_id',
      4 => 'branch_id',
      5 => 'department_id',
      6 => 'employment_status',
      7 => 'email',
      8 => 'phone',
    ),
  ),
  'employee-contacts' => 
  array (
    'table' => 'employee_contacts',
    'label' => 'Employee Contacts',
    'group' => 'People',
    'permission' => 'employees',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'contact_type',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'email',
          1 => 'phone',
          2 => 'address',
          3 => 'other',
        ),
      ),
      3 => 
      array (
        'name' => 'value',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'is_primary',
        'type' => 'checkbox',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'contact_type',
      2 => 'value',
      3 => 'is_primary',
    ),
  ),
  'emergency-contacts' => 
  array (
    'table' => 'employee_emergency_contacts',
    'label' => 'Emergency Contacts',
    'group' => 'People',
    'permission' => 'employees',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'relationship',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'address',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'name',
      2 => 'relationship',
      3 => 'phone',
    ),
  ),
  'employment-history' => 
  array (
    'table' => 'employee_employment',
    'label' => 'Employment History',
    'group' => 'People',
    'permission' => 'employees',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'department_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'departments',
      ),
      4 => 
      array (
        'name' => 'position_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'positions',
      ),
      5 => 
      array (
        'name' => 'job_title',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'employment_type',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'start_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'end_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'salary_amount',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      10 => 
      array (
        'name' => 'salary_type',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'hourly',
          1 => 'daily',
          2 => 'weekly',
          3 => 'monthly',
        ),
      ),
      11 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'ended',
        ),
      ),
      12 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'company_id',
      2 => 'job_title',
      3 => 'start_date',
      4 => 'status',
    ),
  ),
  'attendance' => 
  array (
    'table' => 'attendance_records',
    'label' => 'Attendance',
    'group' => 'Workforce',
    'permission' => 'attendance',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'shift_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'shifts',
      ),
      4 => 
      array (
        'name' => 'work_date',
        'type' => 'date',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'clock_in_at',
        'type' => 'datetime',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'clock_out_at',
        'type' => 'datetime',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'break_minutes',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'scheduled_minutes',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'present',
          1 => 'absent',
          2 => 'late',
          3 => 'on_leave',
          4 => 'pending',
          5 => 'approved',
          6 => 'rejected',
        ),
      ),
      10 => 
      array (
        'name' => 'source',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'web',
          1 => 'qr',
          2 => 'manual',
          3 => 'gps',
        ),
      ),
      11 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'work_date',
      1 => 'employee_id',
      2 => 'branch_id',
      3 => 'clock_in_at',
      4 => 'clock_in_distance_m',
      5 => 'clock_out_at',
      6 => 'clock_out_distance_m',
      7 => 'worked_minutes',
      8 => 'overtime_minutes',
      9 => 'status',
    ),
  ),
  'attendance-adjustments' => 
  array (
    'table' => 'attendance_adjustments',
    'label' => 'Attendance Corrections',
    'group' => 'Workforce',
    'permission' => 'attendance',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'attendance_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'attendance_records',
      ),
      1 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      4 => 
      array (
        'name' => 'proposed_clock_in_at',
        'type' => 'datetime',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'proposed_clock_out_at',
        'type' => 'datetime',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'reason',
        'type' => 'textarea',
        'required' => true,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'pending',
          1 => 'approved',
          2 => 'rejected',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'company_id',
      2 => 'proposed_clock_in_at',
      3 => 'proposed_clock_out_at',
      4 => 'status',
    ),
  ),
  'break-requests' => 
  array (
    'table' => 'break_requests',
    'label' => 'Break Requests',
    'group' => 'Workforce',
    'permission' => 'attendance',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'reason',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'requested_minutes',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'pending',
          1 => 'approved',
          2 => 'rejected',
          3 => 'started',
          4 => 'completed',
          5 => 'expired',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'branch_id',
      2 => 'requested_minutes',
      3 => 'reason',
      4 => 'status',
      5 => 'requested_at',
    ),
  ),
  'shift-templates' => 
  array (
    'table' => 'shift_templates',
    'label' => 'Shift Templates',
    'group' => 'Workforce',
    'permission' => 'shifts',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'start_time',
        'type' => 'time',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'end_time',
        'type' => 'time',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'break_minutes',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'branch_id',
      3 => 'start_time',
      4 => 'end_time',
      5 => 'status',
    ),
  ),
  'shifts' => 
  array (
    'table' => 'shifts',
    'label' => 'Shifts & Rota',
    'group' => 'Workforce',
    'permission' => 'shifts',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'department_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'departments',
      ),
      3 => 
      array (
        'name' => 'template_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'shift_templates',
      ),
      4 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'shift_date',
        'type' => 'date',
        'required' => true,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'start_time',
        'type' => 'time',
        'required' => true,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'end_time',
        'type' => 'time',
        'required' => true,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'break_minutes',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'location',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      10 => 
      array (
        'name' => 'required_staff',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      11 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'draft',
          1 => 'published',
          2 => 'cancelled',
          3 => 'completed',
        ),
      ),
      12 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'shift_date',
      1 => 'title',
      2 => 'company_id',
      3 => 'branch_id',
      4 => 'start_time',
      5 => 'end_time',
      6 => 'required_staff',
      7 => 'status',
    ),
  ),
  'shift-assignments' => 
  array (
    'table' => 'shift_assignments',
    'label' => 'Shift Assignments',
    'group' => 'Workforce',
    'permission' => 'shifts',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'shift_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'shifts',
      ),
      1 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      4 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'assigned',
          1 => 'confirmed',
          2 => 'cancelled',
          3 => 'completed',
        ),
      ),
      5 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'shift_id',
      1 => 'employee_id',
      2 => 'company_id',
      3 => 'status',
    ),
  ),
  'shift-swaps' => 
  array (
    'table' => 'shift_swap_requests',
    'label' => 'Shift Swap Requests',
    'group' => 'Workforce',
    'permission' => 'shifts',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'shift_assignment_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'shift_assignments',
      ),
      1 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'requested_with_employee_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'employees',
      ),
      4 => 
      array (
        'name' => 'reason',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'pending',
          1 => 'approved',
          2 => 'rejected',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'requested_with_employee_id',
      2 => 'company_id',
      3 => 'status',
    ),
  ),
  'availability' => 
  array (
    'table' => 'employee_availability',
    'label' => 'Staff Availability',
    'group' => 'Workforce',
    'permission' => 'shifts',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'weekday',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => '1',
          1 => '2',
          2 => '3',
          3 => '4',
          4 => '5',
          5 => '6',
          6 => '7',
        ),
      ),
      3 => 
      array (
        'name' => 'start_time',
        'type' => 'time',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'end_time',
        'type' => 'time',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'is_available',
        'type' => 'checkbox',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'weekday',
      2 => 'start_time',
      3 => 'end_time',
      4 => 'is_available',
    ),
  ),
  'salary-structures' => 
  array (
    'table' => 'salary_structures',
    'label' => 'Salary Structures',
    'group' => 'Payroll',
    'permission' => 'payroll',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'salary_type',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'hourly',
          1 => 'daily',
          2 => 'weekly',
          3 => 'monthly',
        ),
      ),
      4 => 
      array (
        'name' => 'amount',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'hourly_rate',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'overtime_rate',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'effective_from',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'effective_to',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
      10 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'company_id',
      2 => 'salary_type',
      3 => 'amount',
      4 => 'hourly_rate',
      5 => 'overtime_rate',
      6 => 'status',
    ),
  ),
  'payroll-periods' => 
  array (
    'table' => 'payroll_periods',
    'label' => 'Payroll Periods',
    'group' => 'Payroll',
    'permission' => 'payroll',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'start_date',
        'type' => 'date',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'end_date',
        'type' => 'date',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'pay_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'open',
          1 => 'processing',
          2 => 'closed',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'start_date',
      3 => 'end_date',
      4 => 'pay_date',
      5 => 'status',
    ),
  ),
  'payroll-runs' => 
  array (
    'table' => 'payroll_runs',
    'label' => 'Payroll Runs',
    'group' => 'Payroll',
    'permission' => 'payroll',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'period_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'payroll_periods',
      ),
      3 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'draft',
          1 => 'approved',
          2 => 'paid',
          3 => 'cancelled',
        ),
      ),
      4 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'period_id',
      1 => 'company_id',
      2 => 'status',
      3 => 'total_gross',
      4 => 'total_deductions',
      5 => 'total_net',
    ),
  ),
  'payroll-items' => 
  array (
    'table' => 'payroll_items',
    'label' => 'Payroll Items',
    'group' => 'Payroll',
    'permission' => 'payroll',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'run_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'payroll_runs',
      ),
      1 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      4 => 
      array (
        'name' => 'regular_minutes',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'overtime_minutes',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'hourly_rate',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'overtime_rate',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'bonus',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'commission',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      10 => 
      array (
        'name' => 'holiday_pay',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      11 => 
      array (
        'name' => 'tax_amount',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      12 => 
      array (
        'name' => 'ni_amount',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      13 => 
      array (
        'name' => 'other_deductions',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      14 => 
      array (
        'name' => 'advance_deduction',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      15 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'draft',
          1 => 'approved',
          2 => 'paid',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'company_id',
      2 => 'regular_minutes',
      3 => 'overtime_minutes',
      4 => 'gross_pay',
      5 => 'net_pay',
      6 => 'status',
    ),
  ),
  'payslips' => 
  array (
    'table' => 'payslips',
    'label' => 'Payslips',
    'group' => 'Payroll',
    'permission' => 'payroll',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'payroll_item_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'payroll_items',
      ),
      1 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'period_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'payroll_periods',
      ),
      4 => 
      array (
        'name' => 'payslip_number',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'issued',
          1 => 'paid',
          2 => 'void',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'payslip_number',
      1 => 'employee_id',
      2 => 'company_id',
      3 => 'gross_pay',
      4 => 'total_deductions',
      5 => 'net_pay',
      6 => 'status',
    ),
  ),
  'leave-types' => 
  array (
    'table' => 'leave_types',
    'label' => 'Leave Types',
    'group' => 'Leave',
    'permission' => 'leave',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'code',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'is_paid',
        'type' => 'checkbox',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'default_days',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'requires_document',
        'type' => 'checkbox',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'is_paid',
      3 => 'default_days',
      4 => 'status',
    ),
  ),
  'leave-policies' => 
  array (
    'table' => 'leave_policies',
    'label' => 'Leave Policies',
    'group' => 'Leave',
    'permission' => 'leave',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'leave_type_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'leave_types',
      ),
      2 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'annual_days',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'accrual_method',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'carry_over_days',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'leave_type_id',
      3 => 'annual_days',
      4 => 'status',
    ),
  ),
  'leave-balances' => 
  array (
    'table' => 'leave_balances',
    'label' => 'Leave Balances',
    'group' => 'Leave',
    'permission' => 'leave',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'leave_type_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'leave_types',
      ),
      3 => 
      array (
        'name' => 'year',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'entitled_days',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'used_days',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'pending_days',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'remaining_days',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'company_id',
      2 => 'leave_type_id',
      3 => 'year',
      4 => 'entitled_days',
      5 => 'used_days',
      6 => 'remaining_days',
    ),
  ),
  'leave-requests' => 
  array (
    'table' => 'leave_requests',
    'label' => 'Leave Requests',
    'group' => 'Leave',
    'permission' => 'leave',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'leave_type_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'leave_types',
      ),
      4 => 
      array (
        'name' => 'start_date',
        'type' => 'date',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'end_date',
        'type' => 'date',
        'required' => true,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'days',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'reason',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'pending',
          1 => 'approved',
          2 => 'rejected',
          3 => 'cancelled',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'company_id',
      2 => 'leave_type_id',
      3 => 'start_date',
      4 => 'end_date',
      5 => 'days',
      6 => 'status',
    ),
  ),
  'vacancies' => 
  array (
    'table' => 'job_vacancies',
    'label' => 'Job Vacancies',
    'group' => 'Recruitment',
    'permission' => 'recruitment',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'department_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'departments',
      ),
      3 => 
      array (
        'name' => 'position_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'positions',
      ),
      4 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'requirements',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'location',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'employment_type',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'salary_range',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      10 => 
      array (
        'name' => 'openings',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      11 => 
      array (
        'name' => 'closing_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      12 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'open',
          1 => 'closed',
          2 => 'filled',
          3 => 'draft',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'company_id',
      2 => 'branch_id',
      3 => 'location',
      4 => 'openings',
      5 => 'closing_date',
      6 => 'status',
    ),
  ),
  'candidates' => 
  array (
    'table' => 'candidates',
    'label' => 'Candidates',
    'group' => 'Recruitment',
    'permission' => 'recruitment',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'first_name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'last_name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'address',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'source',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'new',
          1 => 'screening',
          2 => 'interview',
          3 => 'selected',
          4 => 'offer',
          5 => 'hired',
          6 => 'rejected',
        ),
      ),
      8 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'first_name',
      1 => 'last_name',
      2 => 'company_id',
      3 => 'email',
      4 => 'phone',
      5 => 'status',
    ),
  ),
  'applications' => 
  array (
    'table' => 'job_applications',
    'label' => 'Applications',
    'group' => 'Recruitment',
    'permission' => 'recruitment',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'vacancy_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'job_vacancies',
      ),
      1 => 
      array (
        'name' => 'candidate_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'candidates',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'stage',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'application',
          1 => 'screening',
          2 => 'interview',
          3 => 'selection',
          4 => 'job_offer',
          5 => 'contract',
          6 => 'onboarding',
          7 => 'active_employee',
          8 => 'rejected',
        ),
      ),
      4 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'rejected',
          2 => 'hired',
          3 => 'withdrawn',
        ),
      ),
      5 => 
      array (
        'name' => 'rating',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'cover_letter',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'candidate_id',
      1 => 'vacancy_id',
      2 => 'company_id',
      3 => 'stage',
      4 => 'status',
      5 => 'rating',
    ),
  ),
  'interviews' => 
  array (
    'table' => 'interviews',
    'label' => 'Interviews',
    'group' => 'Recruitment',
    'permission' => 'recruitment',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'application_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'job_applications',
      ),
      1 => 
      array (
        'name' => 'candidate_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'candidates',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'interviewer_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'users',
      ),
      4 => 
      array (
        'name' => 'scheduled_at',
        'type' => 'datetime',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'location',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'interview_type',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'scheduled',
          1 => 'completed',
          2 => 'cancelled',
        ),
      ),
      8 => 
      array (
        'name' => 'outcome',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'candidate_id',
      1 => 'company_id',
      2 => 'scheduled_at',
      3 => 'location',
      4 => 'status',
    ),
  ),
  'onboarding' => 
  array (
    'table' => 'onboarding_tasks',
    'label' => 'Onboarding Checklist',
    'group' => 'Recruitment',
    'permission' => 'recruitment',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'candidate_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'candidates',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'due_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'assigned_to',
        'type' => 'fk',
        'required' => false,
        'options' => 'users',
      ),
      7 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'pending',
          1 => 'in_progress',
          2 => 'completed',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'employee_id',
      2 => 'candidate_id',
      3 => 'company_id',
      4 => 'due_date',
      5 => 'status',
    ),
  ),
  'documents' => 
  array (
    'table' => 'employee_documents',
    'label' => 'Employee Documents',
    'group' => 'People',
    'permission' => 'documents',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'category',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'passport',
          1 => 'identity',
          2 => 'contract',
          3 => 'certificate',
          4 => 'training',
          5 => 'right_to_work',
          6 => 'dbs',
          7 => 'licence',
          8 => 'payslip',
          9 => 'warning',
          10 => 'other',
        ),
      ),
      4 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'file',
        'type' => 'file',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'issue_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'expiry_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'verification_status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'pending',
          1 => 'verified',
          2 => 'rejected',
        ),
      ),
      9 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
      10 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'employee_id',
      2 => 'company_id',
      3 => 'category',
      4 => 'expiry_date',
      5 => 'verification_status',
      6 => 'status',
    ),
  ),
  'performance-reviews' => 
  array (
    'table' => 'performance_reviews',
    'label' => 'Performance Reviews',
    'group' => 'HR',
    'permission' => 'hr',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'reviewer_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'users',
      ),
      4 => 
      array (
        'name' => 'review_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'period',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'score',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'strengths',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'areas_to_improve',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'goals',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      10 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'draft',
          1 => 'completed',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'company_id',
      2 => 'review_date',
      3 => 'period',
      4 => 'score',
      5 => 'status',
    ),
  ),
  'disciplinary' => 
  array (
    'table' => 'disciplinary_records',
    'label' => 'Disciplinary Records',
    'group' => 'HR',
    'permission' => 'hr',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'record_type',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'verbal_warning',
          1 => 'written_warning',
          2 => 'final_warning',
          3 => 'suspension',
          4 => 'other',
        ),
      ),
      4 => 
      array (
        'name' => 'incident_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'action_taken',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'expiry_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'expired',
          2 => 'closed',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'company_id',
      2 => 'record_type',
      3 => 'incident_date',
      4 => 'status',
    ),
  ),
  'grievances' => 
  array (
    'table' => 'grievance_records',
    'label' => 'Grievances',
    'group' => 'HR',
    'permission' => 'hr',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'open',
          1 => 'investigating',
          2 => 'resolved',
          3 => 'closed',
        ),
      ),
      6 => 
      array (
        'name' => 'outcome',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'employee_id',
      2 => 'company_id',
      3 => 'status',
    ),
  ),
  'policies' => 
  array (
    'table' => 'policies',
    'label' => 'Policies & Handbook',
    'group' => 'HR',
    'permission' => 'hr',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'category',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'body',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'version',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'draft',
          1 => 'published',
          2 => 'archived',
        ),
      ),
      6 => 
      array (
        'name' => 'published_at',
        'type' => 'datetime',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'company_id',
      2 => 'category',
      3 => 'version',
      4 => 'status',
    ),
  ),
  'training-courses' => 
  array (
    'table' => 'training_courses',
    'label' => 'Training Courses',
    'group' => 'HR',
    'permission' => 'hr',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'provider',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'duration_hours',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'company_id',
      2 => 'provider',
      3 => 'duration_hours',
      4 => 'status',
    ),
  ),
  'employee-training' => 
  array (
    'table' => 'employee_training',
    'label' => 'Employee Training',
    'group' => 'HR',
    'permission' => 'hr',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'course_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'training_courses',
      ),
      3 => 
      array (
        'name' => 'start_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'completion_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'expiry_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'booked',
          1 => 'in_progress',
          2 => 'completed',
          3 => 'expired',
        ),
      ),
      7 => 
      array (
        'name' => 'score',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'course_id',
      2 => 'company_id',
      3 => 'completion_date',
      4 => 'expiry_date',
      5 => 'status',
    ),
  ),
  'announcements' => 
  array (
    'table' => 'announcements',
    'label' => 'Announcements',
    'group' => 'Communication',
    'permission' => 'communication',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'department_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'departments',
      ),
      3 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'body',
        'type' => 'textarea',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'audience',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'company',
          1 => 'branch',
          2 => 'department',
          3 => 'all',
        ),
      ),
      6 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'draft',
          1 => 'published',
        ),
      ),
      7 => 
      array (
        'name' => 'published_at',
        'type' => 'datetime',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'company_id',
      2 => 'branch_id',
      3 => 'audience',
      4 => 'status',
      5 => 'published_at',
    ),
  ),
  'messages' => 
  array (
    'table' => 'messages',
    'label' => 'Internal Messages',
    'group' => 'Communication',
    'permission' => 'communication',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'sender_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'users',
      ),
      2 => 
      array (
        'name' => 'recipient_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'users',
      ),
      3 => 
      array (
        'name' => 'subject',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'body',
        'type' => 'textarea',
        'required' => true,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'subject',
      1 => 'sender_id',
      2 => 'recipient_id',
      3 => 'is_read',
      4 => 'created_at',
    ),
  ),
  'tasks' => 
  array (
    'table' => 'tasks',
    'label' => 'Tasks',
    'group' => 'Operations',
    'permission' => 'tasks',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'priority',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'low',
          1 => 'normal',
          2 => 'high',
          3 => 'urgent',
        ),
      ),
      5 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'pending',
          1 => 'in_progress',
          2 => 'completed',
          3 => 'cancelled',
        ),
      ),
      6 => 
      array (
        'name' => 'due_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'assigned_employee_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'employees',
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'company_id',
      2 => 'branch_id',
      3 => 'assigned_employee_id',
      4 => 'priority',
      5 => 'due_date',
      6 => 'status',
    ),
  ),
  'task-assignments' => 
  array (
    'table' => 'task_assignments',
    'label' => 'Task Assignments',
    'group' => 'Operations',
    'permission' => 'tasks',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'task_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'tasks',
      ),
      1 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'assigned',
          1 => 'in_progress',
          2 => 'completed',
        ),
      ),
      4 => 
      array (
        'name' => 'manager_comment',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'task_id',
      1 => 'employee_id',
      2 => 'company_id',
      3 => 'status',
    ),
  ),
  'clients' => 
  array (
    'table' => 'clients',
    'label' => 'Clients',
    'group' => 'Operations',
    'permission' => 'clients',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'contact_name',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'address',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
      7 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'contact_name',
      3 => 'email',
      4 => 'phone',
      5 => 'status',
    ),
  ),
  'client-contacts' => 
  array (
    'table' => 'client_contacts',
    'label' => 'Client Contacts',
    'group' => 'Operations',
    'permission' => 'clients',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'client_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'clients',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'role',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'is_primary',
        'type' => 'checkbox',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'client_id',
      2 => 'company_id',
      3 => 'email',
      4 => 'phone',
    ),
  ),
  'workplaces' => 
  array (
    'table' => 'workplaces',
    'label' => 'Workplaces',
    'group' => 'Operations',
    'permission' => 'clients',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'client_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'clients',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'address',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'latitude',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
        'help' => 'Decimal degrees, e.g. 51.51354. Used for geofenced clock in/out.',
      ),
      6 => 
      array (
        'name' => 'longitude',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
        'help' => 'Decimal degrees, e.g. -0.13114.',
      ),
      7 => 
      array (
        'name' => 'geofence_radius_m',
        'type' => 'number',
        'required' => false,
        'options' => NULL,
        'help' => 'Allowed distance in metres (25–1000). 120 m recommended indoors.',
      ),
      8 => 
      array (
        'name' => 'geofence_enabled',
        'type' => 'checkbox',
        'required' => false,
        'options' => NULL,
        'help' => 'When on, staff must be inside the radius to clock in/out (GPS + HTTPS required).',
      ),
      9 => 
      array (
        'name' => 'site_manager_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'users',
      ),
      10 => 
      array (
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'options' => NULL,
      ),
      11 => 
      array (
        'name' => 'phone',
        'type' => 'tel',
        'required' => false,
        'options' => NULL,
      ),
      12 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'client_id',
      3 => 'branch_id',
      4 => 'status',
    ),
  ),
  'client-contracts' => 
  array (
    'table' => 'client_contracts',
    'label' => 'Client Contracts',
    'group' => 'Operations',
    'permission' => 'clients',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'client_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'clients',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'workplace_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'workplaces',
      ),
      3 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'start_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'end_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'hourly_rate',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'terms',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'ended',
          2 => 'draft',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'client_id',
      2 => 'company_id',
      3 => 'start_date',
      4 => 'end_date',
      5 => 'hourly_rate',
      6 => 'status',
    ),
  ),
  'allocations' => 
  array (
    'table' => 'employee_allocations',
    'label' => 'Staff Allocations',
    'group' => 'Operations',
    'permission' => 'clients',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'workplace_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'workplaces',
      ),
      3 => 
      array (
        'name' => 'client_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'clients',
      ),
      4 => 
      array (
        'name' => 'start_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'end_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'role',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'hourly_rate',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'ended',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'employee_id',
      1 => 'workplace_id',
      2 => 'company_id',
      3 => 'start_date',
      4 => 'status',
    ),
  ),
  'expense-categories' => 
  array (
    'table' => 'expense_categories',
    'label' => 'Expense Categories',
    'group' => 'Finance',
    'permission' => 'expenses',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'code',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'active',
          1 => 'inactive',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'company_id',
      2 => 'code',
      3 => 'status',
    ),
  ),
  'expenses' => 
  array (
    'table' => 'expenses',
    'label' => 'Expenses',
    'group' => 'Finance',
    'permission' => 'expenses',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      1 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      2 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      3 => 
      array (
        'name' => 'category_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'expense_categories',
      ),
      4 => 
      array (
        'name' => 'title',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'amount',
        'type' => 'money',
        'required' => true,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'expense_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'receipt',
        'type' => 'file',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'pending',
          1 => 'approved',
          2 => 'rejected',
          3 => 'reimbursed',
        ),
      ),
    ),
    'columns' => 
    array (
      0 => 'title',
      1 => 'employee_id',
      2 => 'company_id',
      3 => 'category_id',
      4 => 'amount',
      5 => 'expense_date',
      6 => 'status',
    ),
  ),
  'assets' => 
  array (
    'table' => 'assets',
    'label' => 'Assets & Equipment',
    'group' => 'Operations',
    'permission' => 'assets',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'branch_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'branches',
      ),
      2 => 
      array (
        'name' => 'name',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'asset_code',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'category',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'serial_number',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'condition_status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'new',
          1 => 'good',
          2 => 'fair',
          3 => 'damaged',
          4 => 'lost',
        ),
      ),
      7 => 
      array (
        'name' => 'purchase_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      8 => 
      array (
        'name' => 'purchase_cost',
        'type' => 'money',
        'required' => false,
        'options' => NULL,
      ),
      9 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'available',
          1 => 'assigned',
          2 => 'maintenance',
          3 => 'retired',
        ),
      ),
      10 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'name',
      1 => 'asset_code',
      2 => 'company_id',
      3 => 'branch_id',
      4 => 'category',
      5 => 'condition_status',
      6 => 'status',
    ),
  ),
  'asset-assignments' => 
  array (
    'table' => 'asset_assignments',
    'label' => 'Asset Assignments',
    'group' => 'Operations',
    'permission' => 'assets',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'asset_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'assets',
      ),
      1 => 
      array (
        'name' => 'employee_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'employees',
      ),
      2 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => true,
        'options' => 'companies',
      ),
      3 => 
      array (
        'name' => 'assigned_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      4 => 
      array (
        'name' => 'return_date',
        'type' => 'date',
        'required' => false,
        'options' => NULL,
      ),
      5 => 
      array (
        'name' => 'condition_on_assign',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      6 => 
      array (
        'name' => 'condition_on_return',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      7 => 
      array (
        'name' => 'status',
        'type' => 'select',
        'required' => false,
        'options' => 
        array (
          0 => 'assigned',
          1 => 'returned',
          2 => 'lost',
          3 => 'damaged',
        ),
      ),
      8 => 
      array (
        'name' => 'notes',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'asset_id',
      1 => 'employee_id',
      2 => 'company_id',
      3 => 'assigned_date',
      4 => 'return_date',
      5 => 'status',
    ),
  ),
  'settings' => 
  array (
    'table' => 'system_settings',
    'label' => 'System Settings',
    'group' => 'Admin',
    'permission' => 'settings',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'company_id',
        'type' => 'fk',
        'required' => false,
        'options' => 'companies',
      ),
      1 => 
      array (
        'name' => 'setting_key',
        'type' => 'text',
        'required' => true,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'setting_value',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
      3 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'setting_key',
      1 => 'setting_value',
      2 => 'company_id',
    ),
  ),
  'audit-log' => 
  array (
    'table' => 'activity_logs',
    'label' => 'Audit / Activity Log',
    'group' => 'Admin',
    'permission' => 'reports',
    'fields' => 
    array (
      0 => 
      array (
        'name' => 'action',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      1 => 
      array (
        'name' => 'entity_type',
        'type' => 'text',
        'required' => false,
        'options' => NULL,
      ),
      2 => 
      array (
        'name' => 'description',
        'type' => 'textarea',
        'required' => false,
        'options' => NULL,
      ),
    ),
    'columns' => 
    array (
      0 => 'created_at',
      1 => 'user_id',
      2 => 'action',
      3 => 'entity_type',
      4 => 'entity_id',
      5 => 'description',
    ),
  ),
);

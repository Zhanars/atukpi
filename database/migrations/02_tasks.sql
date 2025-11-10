
create table if not exists tasks(
  id text primary key,
  title text not null,
  description text not null default '',
  status text not null default 'backlog',
  priority text not null default 'normal',
  assignee uuid null,
  due_date date null,
  created_at timestamptz not null default now(),
  updated_at timestamptz not null default now()
);
create index if not exists idx_tasks_status on tasks(status);
create index if not exists idx_tasks_assignee on tasks(assignee);
create index if not exists idx_tasks_due on tasks(due_date);

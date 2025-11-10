
create extension if not exists pgcrypto;
create table if not exists users(
  id uuid default gen_random_uuid() primary key,
  email text not null unique,
  password_hash text not null,
  role text not null default 'user',
  is_blocked boolean not null default false,
  created_at timestamptz not null default now(),
  updated_at timestamptz not null default now()
);

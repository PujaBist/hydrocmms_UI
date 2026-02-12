--
-- PostgreSQL database dump
--

-- Dumped from database version 15.15 (Debian 15.15-1.pgdg13+1)
-- Dumped by pg_dump version 15.15 (Debian 15.15-1.pgdg13+1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: update_updated_at_column(); Type: FUNCTION; Schema: public; Owner: hydropower
--

CREATE FUNCTION public.update_updated_at_column() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$;


ALTER FUNCTION public.update_updated_at_column() OWNER TO hydropower;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: activity_logs; Type: TABLE; Schema: public; Owner: hydropower
--

CREATE TABLE public.activity_logs (
    id integer NOT NULL,
    name character varying(150) NOT NULL,
    url text,
    controller character varying(150),
    request_body json,
    ip_address character varying(45),
    user_agent text,
    user_id integer,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    sync boolean DEFAULT false,
    method character varying(10)
);


ALTER TABLE public.activity_logs OWNER TO hydropower;

--
-- Name: activity_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: hydropower
--

CREATE SEQUENCE public.activity_logs_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.activity_logs_id_seq OWNER TO hydropower;

--
-- Name: activity_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: hydropower
--

ALTER SEQUENCE public.activity_logs_id_seq OWNED BY public.activity_logs.id;


--
-- Name: departments; Type: TABLE; Schema: public; Owner: hydropower
--

CREATE TABLE public.departments (
    id integer NOT NULL,
    name character varying(100) NOT NULL,
    description text,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    sync boolean DEFAULT false,
    remote_reference_id character varying(100),
    deleted_at timestamp without time zone
);


ALTER TABLE public.departments OWNER TO hydropower;

--
-- Name: departments_id_seq; Type: SEQUENCE; Schema: public; Owner: hydropower
--

CREATE SEQUENCE public.departments_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.departments_id_seq OWNER TO hydropower;

--
-- Name: departments_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: hydropower
--

ALTER SEQUENCE public.departments_id_seq OWNED BY public.departments.id;


--
-- Name: permissions; Type: TABLE; Schema: public; Owner: hydropower
--

CREATE TABLE public.permissions (
    id integer NOT NULL,
    name character varying(150) NOT NULL,
    permission_key character varying(150) NOT NULL,
    controller character varying(150),
    method character varying(10),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    sync boolean DEFAULT false,
    remote_reference_id character varying(100)
);


ALTER TABLE public.permissions OWNER TO hydropower;

--
-- Name: permissions_id_seq; Type: SEQUENCE; Schema: public; Owner: hydropower
--

CREATE SEQUENCE public.permissions_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.permissions_id_seq OWNER TO hydropower;

--
-- Name: permissions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: hydropower
--

ALTER SEQUENCE public.permissions_id_seq OWNED BY public.permissions.id;


--
-- Name: role_permissions; Type: TABLE; Schema: public; Owner: hydropower
--

CREATE TABLE public.role_permissions (
    role_id integer NOT NULL,
    permission_id integer NOT NULL,
    sync boolean DEFAULT false
);


ALTER TABLE public.role_permissions OWNER TO hydropower;

--
-- Name: roles; Type: TABLE; Schema: public; Owner: hydropower
--

CREATE TABLE public.roles (
    id integer NOT NULL,
    name character varying(100) NOT NULL,
    description text NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    sync boolean DEFAULT false,
    remote_reference_id character varying(100),
    deleted_at timestamp without time zone
);


ALTER TABLE public.roles OWNER TO hydropower;

--
-- Name: roles_id_seq; Type: SEQUENCE; Schema: public; Owner: hydropower
--

CREATE SEQUENCE public.roles_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.roles_id_seq OWNER TO hydropower;

--
-- Name: roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: hydropower
--

ALTER SEQUENCE public.roles_id_seq OWNED BY public.roles.id;


--
-- Name: user_roles; Type: TABLE; Schema: public; Owner: hydropower
--

CREATE TABLE public.user_roles (
    role_id integer NOT NULL,
    user_id integer NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    sync boolean DEFAULT false
);


ALTER TABLE public.user_roles OWNER TO hydropower;

--
-- Name: users; Type: TABLE; Schema: public; Owner: hydropower
--

CREATE TABLE public.users (
    id integer NOT NULL,
    name character varying(100) NOT NULL,
    display_name character varying(100) NOT NULL,
    email character varying(150) NOT NULL,
    phone character varying(20),
    email_verified_at timestamp without time zone,
    password character varying(255) NOT NULL,
    image_url text,
    sign_url character varying(255),
    reset_token character varying(255),
    reset_token_expires_at timestamp without time zone,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    sync boolean DEFAULT false,
    remote_reference_id character varying(100),
    deleted_at timestamp without time zone,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    department_id bigint
);


ALTER TABLE public.users OWNER TO hydropower;
--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: hydropower
--

CREATE SEQUENCE public.users_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.users_id_seq OWNER TO hydropower;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: hydropower
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;

--
-- Name: activity_logs id; Type: DEFAULT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.activity_logs ALTER COLUMN id SET DEFAULT nextval('public.activity_logs_id_seq'::regclass);


--
-- Name: departments id; Type: DEFAULT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.departments ALTER COLUMN id SET DEFAULT nextval('public.departments_id_seq'::regclass);


--
-- Name: permissions id; Type: DEFAULT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.permissions ALTER COLUMN id SET DEFAULT nextval('public.permissions_id_seq'::regclass);


--
-- Name: roles id; Type: DEFAULT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.roles ALTER COLUMN id SET DEFAULT nextval('public.roles_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: activity_logs activity_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.activity_logs
    ADD CONSTRAINT activity_logs_pkey PRIMARY KEY (id);


--
-- Name: departments departments_department_name_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.departments
    ADD CONSTRAINT departments_department_name_key UNIQUE (name);


--
-- Name: departments departments_pkey; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.departments
    ADD CONSTRAINT departments_pkey PRIMARY KEY (id);


--
-- Name: departments departments_remote_reference_id_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.departments
    ADD CONSTRAINT departments_remote_reference_id_key UNIQUE (remote_reference_id);


--
-- Name: role_permissions permission_role_role_id_permission_id_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.role_permissions
    ADD CONSTRAINT permission_role_role_id_permission_id_key UNIQUE (role_id, permission_id);


--
-- Name: permissions permissions_key_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_key_key UNIQUE (permission_key);


--
-- Name: permissions permissions_name_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_name_key UNIQUE (name);


--
-- Name: permissions permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_pkey PRIMARY KEY (id);


--
-- Name: permissions permissions_remote_reference_id_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_remote_reference_id_key UNIQUE (remote_reference_id);


--
-- Name: role_permissions role_permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.role_permissions
    ADD CONSTRAINT role_permissions_pkey PRIMARY KEY (role_id, permission_id);


--
-- Name: user_roles role_users_role_id_user_id_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT role_users_role_id_user_id_key UNIQUE (role_id, user_id);


--
-- Name: roles roles_name_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_name_key UNIQUE (name);


--
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- Name: roles roles_remote_reference_id_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_remote_reference_id_key UNIQUE (remote_reference_id);


--
-- Name: user_roles user_roles_pkey; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT user_roles_pkey PRIMARY KEY (user_id, role_id);


--
-- Name: users users_email_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_key UNIQUE (email);


--
-- Name: users users_name_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--
-- Commenting it as multiple users can have the same
-- ALTER TABLE ONLY public.users
--     ADD CONSTRAINT users_name_key UNIQUE (name);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);
--
-- Name: users users_remote_reference_id_key; Type: CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_remote_reference_id_key UNIQUE (remote_reference_id);


--
-- Name: activity_logs update_activity_logs_updated_at; Type: TRIGGER; Schema: public; Owner: hydropower
--

CREATE TRIGGER update_activity_logs_updated_at BEFORE UPDATE ON public.activity_logs FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();

--
-- Name: departments update_departments_updated_at; Type: TRIGGER; Schema: public; Owner: hydropower
--

CREATE TRIGGER update_departments_updated_at BEFORE UPDATE ON public.departments FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();

--
-- Name: permissions update_permissions_updated_at; Type: TRIGGER; Schema: public; Owner: hydropower
--

CREATE TRIGGER update_permissions_updated_at BEFORE UPDATE ON public.permissions FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();

--
-- Name: roles update_roles_updated_at; Type: TRIGGER; Schema: public; Owner: hydropower
--

CREATE TRIGGER update_roles_updated_at BEFORE UPDATE ON public.roles FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();

--
-- Name: users update_users_updated_at; Type: TRIGGER; Schema: public; Owner: hydropower
--

CREATE TRIGGER update_users_updated_at BEFORE UPDATE ON public.users FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();

--
-- Name: activity_logs activity_logs_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.activity_logs
    ADD CONSTRAINT activity_logs_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: users fk_user_department; Type: FK CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT fk_user_department FOREIGN KEY (department_id) REFERENCES public.departments(id);


--
-- Name: role_permissions permission_role_permission_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.role_permissions
    ADD CONSTRAINT permission_role_permission_id_fkey FOREIGN KEY (permission_id) REFERENCES public.permissions(id);


--
-- Name: role_permissions permission_role_role_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.role_permissions
    ADD CONSTRAINT permission_role_role_id_fkey FOREIGN KEY (role_id) REFERENCES public.roles(id);


--
-- Name: user_roles role_users_role_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT role_users_role_id_fkey FOREIGN KEY (role_id) REFERENCES public.roles(id);


--
-- Name: user_roles role_users_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: hydropower
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT role_users_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: SCHEMA public; Type: ACL; Schema: -; Owner: pg_database_owner
--

REVOKE USAGE ON SCHEMA public FROM PUBLIC;
GRANT ALL ON SCHEMA public TO hydropower;
GRANT ALL ON SCHEMA public TO PUBLIC;


--
-- PostgreSQL database dump complete

-- Additional Tables

-- ENUMS
CREATE TYPE public.inventory_category_enum AS ENUM ('spares', 'equipments', 'extra_items', 'tools','consumables');
CREATE TYPE public.consumable_type_enum AS ENUM ('consumable', 'spares');
CREATE TYPE public.asset_condition_enum AS ENUM ('active', 'scrap');
CREATE TYPE public.tackle_type_enum AS ENUM ('tools', 'equipments');
CREATE TYPE public.payment_method_enum AS ENUM ('cash', 'cheque', 'credit');
CREATE TYPE public.receipt_status_enum AS ENUM ('pending', 'verified', 'rejected');
CREATE TYPE public.work_order_template_priority_enum AS ENUM ('p1-Urgent', 'p2-Normal');
CREATE TYPE public.work_order_template_status_enum AS ENUM ('active', 'paused', 'closed');
CREATE TYPE public.work_order_template_schedule_type_enum AS ENUM ('day', 'week', 'month', 'year');
CREATE TYPE public.work_order_status_enum AS ENUM ('created','scheduled','in-progress','inventory-dispatched','inventory-returned','technical-closed','verified','closed','rejected');

-- -- If existing DB still has the misspelled enum, rename it safely
-- DO $$
-- BEGIN
--     IF EXISTS (
--         SELECT 1 FROM pg_type t JOIN pg_enum e ON t.oid = e.enumtypid
--         WHERE t.typname = 'work_order_status_enum' AND e.enumlabel = 'techincal-closed'
--     ) THEN
--         ALTER TYPE public.work_order_status_enum RENAME VALUE 'techincal-closed' TO 'technical-closed';
--     END IF;
-- END
-- $$;

-- -- Fix any existing rows that used the misspelled value
-- UPDATE public.preventive_work_order SET status = 'technical-closed' WHERE status = 'techincal-closed';
-- UPDATE public.corrective_work_order SET status = 'technical-closed' WHERE status = 'techincal-closed';
CREATE TYPE public.work_order_dispatchables_status_enum AS ENUM ('inventory-dispatched','inventory-returned');
CREATE TYPE public.template_item_type_enum AS ENUM ('tool', 'consumable', 'spare', 'extra_item', 'form');

CREATE TABLE public.inventory_type (
    id SERIAL PRIMARY KEY,
    type_name VARCHAR(255) NOT NULL,
    description TEXT,
    parent_id INTEGER REFERENCES public.inventory_type(id),
    min_stock INTEGER NOT NULL DEFAULT 0,
    type public.inventory_category_enum NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.locations (
    id SERIAL PRIMARY KEY,
    location_name VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    parent_id INTEGER REFERENCES public.locations(id) ON DELETE SET NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.consumables (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    maker VARCHAR(255) DEFAULT NULL,
    inventory_code VARCHAR(255) DEFAULT NULL,
    msn_code VARCHAR(255) DEFAULT NULL,
    drawing_code VARCHAR(255) DEFAULT NULL,
    model_no VARCHAR(255) DEFAULT NULL,
    technical_specifications TEXT DEFAULT NULL,
    description TEXT,
    location_id INTEGER NULL REFERENCES public.locations(id),
    inventory_type_id INTEGER REFERENCES public.inventory_type(id),
    consumable_type public.consumable_type_enum NOT NULL,
    price NUMERIC(10,2) NOT NULL DEFAULT 0.00,
    min_stock INTEGER NOT NULL DEFAULT 0,
    stock INTEGER NOT NULL DEFAULT 0,
    stock_defective INTEGER NOT NULL DEFAULT 0,
    unit VARCHAR(50) DEFAULT NULL,
    last_stocked TIMESTAMP NULL,
    image_url VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.asset_types (
    id SERIAL PRIMARY KEY,
    type_name VARCHAR(255) NOT NULL,
    description TEXT,
    parent_id INTEGER REFERENCES public.asset_types(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.assets (
    id SERIAL PRIMARY KEY,
    asset_name VARCHAR(255) NOT NULL,
    description TEXT,
    location_id INTEGER NULL REFERENCES public.locations(id),
    image_url VARCHAR(255) NULL,
    asset_condition public.asset_condition_enum NOT NULL,
    asset_type_id INTEGER REFERENCES public.asset_types(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.extra_items (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location_id INTEGER NULL REFERENCES public.locations(id),
    inventory_type_id INTEGER REFERENCES public.inventory_type(id),
    description TEXT DEFAULT NULL,
    inventory_code VARCHAR(255) DEFAULT NULL,
    image_url VARCHAR(255) NULL,
    price NUMERIC(10,2) NOT NULL DEFAULT 0.00,
    min_stock INTEGER NOT NULL DEFAULT 0,
    stock INTEGER NOT NULL DEFAULT 0,
    stock_defective INTEGER NOT NULL DEFAULT 0,
    last_stocked TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.tackles (
    id SERIAL PRIMARY KEY,
    inventory_code VARCHAR(255) DEFAULT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    tackle_type public.tackle_type_enum NOT NULL,
    location_id INTEGER NULL REFERENCES public.locations(id),
    inventory_type_id INTEGER REFERENCES public.inventory_type(id),
    price NUMERIC(10,2) NOT NULL DEFAULT 0.00,
    image_url VARCHAR(255) NULL,
    min_stock INTEGER NOT NULL DEFAULT 0,
    stock INTEGER NOT NULL DEFAULT 0,
    stock_defective INTEGER NOT NULL DEFAULT 0,
    last_stocked TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.work_order_templates (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    location_id INTEGER NOT NULL REFERENCES public.locations(id),
    asset_id INTEGER NOT NULL REFERENCES public.assets(id),
    billable BOOLEAN DEFAULT FALSE,
    schedule_start DATE NULL,
    crew_size INTEGER DEFAULT 1,
    estimated_manpower_hours DECIMAL(10,2) DEFAULT 1.00,
    priority public.work_order_template_priority_enum DEFAULT 'p2-Normal',
    status public.work_order_template_status_enum DEFAULT 'active',
    pause_generation BOOLEAN DEFAULT FALSE,
    schedule_type public.work_order_template_schedule_type_enum DEFAULT 'day',
    schedule_interval INT NOT NULL DEFAULT 1,
    instructions TEXT,
    safety_measures TEXT,
    comments TEXT,
    sub_code VARCHAR(255) NULL,
    first_start TIMESTAMP,
    last_generated TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.preventive_work_order (
    id SERIAL PRIMARY KEY,
    template_id INTEGER NOT NULL REFERENCES public.work_order_templates(id),
    scheduled_by INTEGER NOT NULL REFERENCES public.users(id),
    assigned_to INTEGER REFERENCES public.users(id),
    assigned_by INTEGER REFERENCES public.users(id),
    closed_by INTEGER REFERENCES public.users(id),
    rejected_by INTEGER REFERENCES public.users(id),
    schedule_start_date TIMESTAMP,
    schedule_finish_date TIMESTAMP,
    actual_start_date TIMESTAMP,
    technical_close_date TIMESTAMP,
    close_date TIMESTAMP,
    rejected_at TIMESTAMP,
    status public.work_order_status_enum DEFAULT 'created',
    comments TEXT,
    rejection_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.template_items (
    id SERIAL PRIMARY KEY,
    template_id INTEGER NOT NULL REFERENCES public.work_order_templates(id),
    item_type public.template_item_type_enum NOT NULL,
    item_id INTEGER NOT NULL,
    qty INTEGER,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE INDEX idx_template_items_template ON public.template_items(template_id);
CREATE INDEX idx_template_items_item ON public.template_items(item_type, item_id);

-- Index for fast parent lookups (dropdowns)
CREATE INDEX IF NOT EXISTS idx_locations_parent_id ON public.locations(parent_id);

CREATE TABLE public.forms (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    fields JSONB NOT NULL DEFAULT '[]',
    version INTEGER DEFAULT 1,
    created_by_id INTEGER NOT NULL REFERENCES public.users(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- System Health Templates Table (blueprints)
CREATE TABLE IF NOT EXISTS public.system_health_templates (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    fields JSONB NOT NULL DEFAULT '[]',
    version INTEGER DEFAULT 1,
    created_by_id INTEGER NOT NULL REFERENCES public.users(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- System Logs Table (each log references an asset and optionally a template)
CREATE TABLE IF NOT EXISTS public.system_logs (
    id SERIAL PRIMARY KEY,
    asset_id INTEGER NOT NULL REFERENCES public.assets(id),
    template_id INTEGER REFERENCES public.system_health_templates(id),
    data JSONB NOT NULL DEFAULT '{}',
    created_by_id INTEGER REFERENCES public.users(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- Asset <-> Template join table (many-to-many)
CREATE TABLE IF NOT EXISTS public.asset_templates (
    asset_id INTEGER NOT NULL REFERENCES public.assets(id) ON DELETE CASCADE,
    template_id INTEGER NOT NULL REFERENCES public.system_health_templates(id) ON DELETE CASCADE,
    PRIMARY KEY (asset_id, template_id)
);

-- Indexes for system logs
CREATE INDEX IF NOT EXISTS idx_system_logs_created_at ON public.system_logs (created_at);
CREATE INDEX IF NOT EXISTS idx_system_logs_timestamp ON public.system_logs (timestamp);
CREATE INDEX IF NOT EXISTS idx_system_logs_asset_id ON public.system_logs (asset_id);
CREATE INDEX IF NOT EXISTS idx_system_logs_template_id ON public.system_logs (template_id);
CREATE INDEX IF NOT EXISTS idx_system_logs_updated_at ON public.system_logs (updated_at);
CREATE INDEX IF NOT EXISTS idx_system_logs_deleted_at ON public.system_logs (deleted_at);


-- Backfill timestamp for any existing rows (no-op on fresh DB)
UPDATE public.system_logs SET timestamp = created_at WHERE timestamp IS NULL;

CREATE TABLE public.work_order_forms (
    id SERIAL PRIMARY KEY,
    work_order_id INTEGER NOT NULL REFERENCES public.preventive_work_order(id),
    form_id INTEGER NOT NULL REFERENCES public.forms(id),
    form_version INTEGER,
    is_required BOOLEAN DEFAULT TRUE,
    data JSONB NOT NULL DEFAULT '{}',
    submitted_by_id INTEGER REFERENCES public.users(id),
    submitted_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE INDEX idx_work_order_forms_work_order ON public.work_order_forms(work_order_id);
CREATE INDEX idx_work_order_forms_form ON public.work_order_forms(form_id);

-- Table: receipts (Inwards)
CREATE TABLE public.receipts (
    id SERIAL PRIMARY KEY,
    receipt_number VARCHAR(255),
    description TEXT,
    bill_date DATE NOT NULL,
    bill_amount DECIMAL(10,2) NOT NULL,
    payment_method public.payment_method_enum DEFAULT 'cash',
    bank_name VARCHAR(255) DEFAULT NULL,
    cheque_number VARCHAR(255) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    entry_by INTEGER NOT NULL REFERENCES public.users(id),
    checked_by INTEGER REFERENCES public.users(id),
    status public.receipt_status_enum DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

-- Table: receiptables (Polymorphic Join for Items)
CREATE TABLE public.receiptables (
    id SERIAL PRIMARY KEY,
    receipt_id INTEGER NOT NULL REFERENCES public.receipts(id),
    receiptable_type public.inventory_category_enum NOT NULL,
    receiptable_id INTEGER NOT NULL,
    qty INTEGER NOT NULL CHECK (qty > 0),
    price DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

-- Table: requisitions (Outwards)
CREATE TABLE public.requisitions (
    id SERIAL PRIMARY KEY,
    ref_code VARCHAR(100),
    entry_by INTEGER NOT NULL REFERENCES public.users(id),
    checked_by INTEGER REFERENCES public.users(id),
    approved_by INTEGER REFERENCES public.users(id),
    gen_date DATE DEFAULT CURRENT_DATE,
    type public.inventory_category_enum NOT NULL,
    checked_date DATE DEFAULT NULL,
    approved_date DATE DEFAULT NULL,
    is_fulfilled BOOLEAN DEFAULT FALSE,
    fulfilled_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) DEFAULT NULL
);

-- Table: requisitionables (Polymorphic Join for Requests)
CREATE TABLE public.requisitionables (
    id SERIAL PRIMARY KEY,
    requisition_id INTEGER NOT NULL REFERENCES public.requisitions(id),
    requisitionable_type public.inventory_category_enum NOT NULL,
    requisitionable_id INTEGER NOT NULL,
    request_qty INTEGER NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) DEFAULT NULL
);

CREATE TABLE public.store_returns (
    id SERIAL PRIMARY KEY,
    ref_code VARCHAR(100),
    requisition_id INTEGER REFERENCES public.requisitions(id),
    entry_by INTEGER NOT NULL REFERENCES public.users(id),
    checked_by INTEGER REFERENCES public.users(id),
    approved_by INTEGER REFERENCES public.users(id),
    gen_date DATE DEFAULT CURRENT_DATE,
    type public.inventory_category_enum NOT NULL,
    checked_date DATE DEFAULT NULL,
    approved_date DATE DEFAULT NULL,
    returned_date DATE DEFAULT NULL,
    status public.receipt_status_enum DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) DEFAULT NULL
);

CREATE TABLE public.store_returnables (
    id SERIAL PRIMARY KEY,
    store_return_id INTEGER NOT NULL REFERENCES public.store_returns(id),
    returnable_type public.inventory_category_enum NOT NULL,
    returnable_id INTEGER NOT NULL,
    return_qty INTEGER NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) DEFAULT NULL
);

CREATE TABLE public.damage_reports (
    id SERIAL PRIMARY KEY,
    reported_by INTEGER NOT NULL REFERENCES public.users(id),
    report_date DATE DEFAULT CURRENT_DATE,
    description TEXT,
    verified_by INTEGER REFERENCES public.users(id),
    verified_date DATE DEFAULT NULL,
    verify_note TEXT,
    image_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) DEFAULT NULL
);

CREATE TABLE public.damage_reportables (
    id SERIAL PRIMARY KEY,
    damage_report_id INTEGER NOT NULL REFERENCES public.damage_reports(id),
    reportable_type public.inventory_category_enum NOT NULL,
    reportable_id INTEGER NOT NULL,
    qty INTEGER NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) DEFAULT NULL
);

CREATE TABLE public.template_dispatchebles (
    template_id SERIAL PRIMARY KEY,
    dispatchable_type public.inventory_category_enum NOT NULL,
    dispatchable_id INTEGER NOT NULL,
    qty INTEGER,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.work_order_dispatchebles (
    id SERIAL PRIMARY KEY,
    work_order_id INTEGER NOT NULL REFERENCES public.preventive_work_order(id),
    dispatchable_type public.inventory_category_enum NOT NULL,
    dispatchable_id INTEGER NOT NULL,
    qty INTEGER,
    dispatched_to INTEGER REFERENCES public.users(id),
    dispatched_by INTEGER REFERENCES public.users(id),
    dispatched_date TIMESTAMP,
    status public.work_order_dispatchables_status_enum DEFAULT 'inventory-dispatched',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE TABLE public.global_configurations (
    id SERIAL PRIMARY KEY,
    key VARCHAR(255) NOT NULL UNIQUE,
    value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);


CREATE TABLE IF NOT EXISTS public.site_configs (
    id SERIAL PRIMARY KEY,
    mqttip VARCHAR(255) DEFAULT '192.168.100.52',
    mqttport INTEGER DEFAULT 1883,
    enable_encryption BOOLEAN DEFAULT FALSE,
    mqttusername VARCHAR(255),
    mqttpassword VARCHAR(255)
);

CREATE TABLE public.manpower_details (
    id SERIAL PRIMARY KEY,
    work_order_id INTEGER REFERENCES public.preventive_work_order(id),
    user_id INTEGER NOT NULL REFERENCES public.users(id),
    work_hours INTEGER DEFAULT 0,
    work_minutes INTEGER DEFAULT 0,
    overtime_hours INTEGER DEFAULT 0,
    overtime_minutes INTEGER DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL,
    CHECK (work_minutes BETWEEN 0 AND 59),
    CHECK (overtime_minutes BETWEEN 0 AND 59)
);



-- Create triggers for updated_at
CREATE TRIGGER update_forms_updated_at
BEFORE UPDATE ON public.forms
FOR EACH ROW
EXECUTE FUNCTION public.update_updated_at_column();


-- Triggers for updated_at
CREATE TRIGGER update_inventory_type_updated_at BEFORE UPDATE ON public.inventory_type FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_locations_updated_at BEFORE UPDATE ON public.locations FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_consumables_updated_at BEFORE UPDATE ON public.consumables FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_asset_types_updated_at BEFORE UPDATE ON public.asset_types FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_assets_updated_at BEFORE UPDATE ON public.assets FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_extra_items_updated_at BEFORE UPDATE ON public.extra_items FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_tackles_updated_at BEFORE UPDATE ON public.tackles FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_template_items_updated_at BEFORE UPDATE ON public.template_items FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_work_order_forms_updated_at BEFORE UPDATE ON public.work_order_forms FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_receipts_updated_at BEFORE UPDATE ON public.receipts FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_receiptables_updated_at BEFORE UPDATE ON public.receiptables FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_requisitions_updated_at BEFORE UPDATE ON public.requisitions FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_store_returns_updated_at BEFORE UPDATE ON public.store_returns FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_store_returnables_updated_at BEFORE UPDATE ON public.store_returnables FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_damage_reports_updated_at BEFORE UPDATE ON public.damage_reports FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_damage_reportables_updated_at BEFORE UPDATE ON public.damage_reportables FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_work_order_templates_updated_at BEFORE UPDATE ON public.work_order_templates FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_preventive_work_order_updated_at BEFORE UPDATE ON public.preventive_work_order FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_template_dispatchebles_updated_at BEFORE UPDATE ON public.template_dispatchebles FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();
CREATE TRIGGER update_work_order_dispatchebles_updated_at BEFORE UPDATE ON public.work_order_dispatchebles FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();


-- Seed Data

-- Insert Permissions
INSERT INTO public.permissions (name, permission_key, controller, method, created_at, updated_at) VALUES
('View Dashboard', 'dashboard.view', 'DashboardController', 'GET', NOW(), NOW()),
('View Users', 'users.view', 'UserController', 'GET', NOW(), NOW()),
('Create Users', 'users.create', 'UserController', 'POST', NOW(), NOW()),
('Edit Users', 'users.edit', 'UserController', 'PUT', NOW(), NOW()),
('Delete Users', 'users.delete', 'UserController', 'DELETE', NOW(), NOW()),
('View Roles', 'roles.view', 'RoleController', 'GET', NOW(), NOW()),
('Create Roles', 'roles.create', 'RoleController', 'POST', NOW(), NOW()),
('Edit Roles', 'roles.edit', 'RoleController', 'PUT', NOW(), NOW()),
('Delete Roles', 'roles.delete', 'RoleController', 'DELETE', NOW(), NOW()),
('View Departments', 'departments.view', 'DepartmentController', 'GET', NOW(), NOW()),
('Create Departments', 'departments.create', 'DepartmentController', 'POST', NOW(), NOW()),
('Edit Departments', 'departments.edit', 'DepartmentController', 'PUT', NOW(), NOW()),
('Delete Departments', 'departments.delete', 'DepartmentController', 'DELETE', NOW(), NOW()),
('View Stock Reports', 'reports.view', 'ReportController', 'GET', NOW(), NOW()),
('View Asset Charts', 'charts.view', 'AssetReportController', 'GET', NOW(), NOW()),
('View Admin Roster', 'roster.view_admin', 'RosterController', 'GET', NOW(), NOW()),
('Manage Shift Templates', 'roster.templates.manage', 'RosterController', 'GET', NOW(), NOW()),
('Process Swap Requests', 'roster.requests.manage', 'SwapController', 'GET', NOW(), NOW()),
('View Calendar', 'roster.calendar.view', 'RosterController', 'GET', NOW(), NOW()),
-- Actions
('Assign Roster Users', 'roster.assign', 'RosterController', 'POST', NOW(), NOW()),
('Generate Roster Slots', 'roster.generate', 'RosterController', 'POST', NOW(), NOW()),
('Bulk Propagate Roster', 'roster.bulk_propagate', 'RosterController', 'POST', NOW(), NOW()),

-- System Health Permissions
('View System Health', 'system_health.view', 'SystemHealthController', 'GET', NOW(), NOW()),
('Create System Health', 'system_health.create', 'SystemHealthController', 'POST', NOW(), NOW()),
('Edit System Health', 'system_health.edit', 'SystemHealthController', 'PUT', NOW(), NOW()),
-- System Health Templates
('View System Health Templates', 'system_health.templates.view', 'SystemHealthTemplateController', 'GET', NOW(), NOW()),
('Create System Health Templates', 'system_health.templates.create', 'SystemHealthTemplateController', 'POST', NOW(), NOW()),
('Edit System Health Templates', 'system_health.templates.edit', 'SystemHealthTemplateController', 'PUT', NOW(), NOW()),
('Delete System Health Templates', 'system_health.templates.delete', 'SystemHealthTemplateController', 'DELETE', NOW(), NOW()),
-- System Logs
('View System Logs', 'system_logs.view', 'SystemLogController', 'GET', NOW(), NOW()),
('Create System Logs', 'system_logs.create', 'SystemLogController', 'POST', NOW(), NOW()),
-- Log history view (separate permission to control access to the Log History page)
('View System Log History', 'system_logs.history.view', 'SystemLogController', 'GET', NOW(), NOW()),

-- User Views
('View Personal Schedule', 'roster.my_schedule', 'RosterController', 'GET', NOW(), NOW()),
('Request Shift Swap', 'roster.swap_request', 'SwapController', 'POST', NOW(), NOW()),
('Create Corrective Work Order', 'work_orders.create', 'WorkOrderController', 'GET', NOW(), NOW())
ON CONFLICT (permission_key) DO NOTHING;

-- Add permission for managing manpower entries on work orders
INSERT INTO public.permissions (name, permission_key, controller, method, created_at, updated_at)
VALUES ('Manage Work Order Manpower', 'work_orders.manage_manpower', 'WorkOrderController', 'POST', NOW(), NOW())
ON CONFLICT (permission_key) DO NOTHING;

-- Insert Admin Role
INSERT INTO public.roles (name, description, created_at, updated_at)
VALUES ('Admin', 'Administrator with full access', NOW(), NOW())
ON CONFLICT (name) DO NOTHING;

-- Assign All Permissions to Admin Role
INSERT INTO public.role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM public.roles r, public.permissions p
WHERE r.name = 'Admin'
ON CONFLICT (role_id, permission_id) DO NOTHING;

-- Insert Admin User
INSERT INTO public.users (name, display_name, email, password, created_at, updated_at)
VALUES ('Admin User', 'Admin', 'admin@biticonic.com', '$2a$10$3yv.HH9jLEjDv32p9kO3RubJ7AApbPZY775zjoemGNftBrhSt.8.G', NOW(), NOW())
ON CONFLICT (email) DO NOTHING;


-- Assign Role
INSERT INTO public.user_roles (user_id, role_id)
SELECT u.id, r.id
FROM public.users u, public.roles r
WHERE u.email = 'admin@biticonic.com' AND r.name = 'Admin'
ON CONFLICT (user_id, role_id) DO NOTHING;


-- Seed Locations
INSERT INTO public.locations (location_name, description, parent_id) VALUES
('Main Warehouse', 'Central storage for all items', NULL),
('Site A', 'Primary operation site', NULL),
('Site B', 'Secondary operation site', NULL),
('Warehouse Shelf A1', 'Spares & Consumables Section', 1),
('Warehouse Shelf B2', 'Tools & Equipment Section', 1),
('Warehouse Shelf C3', 'Extra Items & Supplies Section', 1),
('Site A Store Room', 'On-site equipment storage', 2),
('Site B Equipment Lock', 'Secondary site storage', 3),
('Maintenance Shop', 'Repair and maintenance area', 1);

-- Seed Inventory Types
INSERT INTO public.inventory_type (type_name, description, type, min_stock) VALUES
('General Spares', 'General purpose spares', 'spares', 10),
('Power Tools', 'Electric and pneumatic tools', 'tools', 5),
('Safety Equipment', 'PPE and safety gear', 'equipments', 20),
('Office Supplies', 'Stationery and office items', 'extra_items', 50),
('Fluid', 'Liquid Materials', 'consumables', 50),
('Hand Tools','Hand Tools',  'tools', '50'),
('Power Tools', 'Power Tools', 'tools', '50'),
('Electric Equipment','Electric Equipment',  'equipments', '50'),
('Water Equipment', 'Water Equipment', 'equipments', '50');

-- Seed Asset Types
INSERT INTO public.asset_types (type_name, description) VALUES
('Heavy Machinery', 'Large industrial machines'),
('Vehicles', 'Transport and utility vehicles'),
('IT Equipment', 'Computers and servers');

-- Add Permissions for New Resources
INSERT INTO public.permissions (name, permission_key, controller, method, created_at, updated_at) VALUES
('View Assets', 'assets.view', 'AssetController', 'GET', NOW(), NOW()),
('Create Assets', 'assets.create', 'AssetController', 'POST', NOW(), NOW()),
('Edit Assets', 'assets.edit', 'AssetController', 'PUT', NOW(), NOW()),
('Delete Assets', 'assets.delete', 'AssetController', 'DELETE', NOW(), NOW()),

('View Consumables', 'consumables.view', 'ConsumableController', 'GET', NOW(), NOW()),
('Create Consumables', 'consumables.create', 'ConsumableController', 'POST', NOW(), NOW()),
('Edit Consumables', 'consumables.edit', 'ConsumableController', 'PUT', NOW(), NOW()),
('Delete Consumables', 'consumables.delete', 'ConsumableController', 'DELETE', NOW(), NOW()),

('View Spares', 'spares.view', 'SpareController', 'GET', NOW(), NOW()),
('Create Spares', 'spares.create', 'SpareController', 'POST', NOW(), NOW()),
('Edit Spares', 'spares.edit', 'SpareController', 'PUT', NOW(), NOW()),
('Delete Spares', 'spares.delete', 'SpareController', 'DELETE', NOW(), NOW()),

('View Extra Items', 'extra_items.view', 'ExtraItemController', 'GET', NOW(), NOW()),
('Create Extra Items', 'extra_items.create', 'ExtraItemController', 'POST', NOW(), NOW()),
('Edit Extra Items', 'extra_items.edit', 'ExtraItemController', 'PUT', NOW(), NOW()),
('Delete Extra Items', 'extra_items.delete', 'ExtraItemController', 'DELETE', NOW(), NOW()),

('View Tackles', 'tackles.view', 'TackleController', 'GET', NOW(), NOW()),
('Create Tackles', 'tackles.create', 'TackleController', 'POST', NOW(), NOW()),
('Edit Tackles', 'tackles.edit', 'TackleController', 'PUT', NOW(), NOW()),
('Delete Tackles', 'tackles.delete', 'TackleController', 'DELETE', NOW(), NOW()),

('View Receipts', 'receipts.view', 'ReceiptController', 'GET', NOW(), NOW()),
('Create Receipts', 'receipts.create', 'ReceiptController', 'POST', NOW(), NOW()),
('Edit Receipts', 'receipts.edit', 'ReceiptController', 'PUT', NOW(), NOW()),
('Delete Receipts', 'receipts.delete', 'ReceiptController', 'DELETE', NOW(), NOW()),
('Verify Receipts', 'receipts:verify', 'ReceiptController', 'POST', NOW(), NOW()),

('View Activity Logs', 'activity_logs.view', 'AuditLogController', 'GET', NOW(), NOW()),

('View Requisitions', 'requisitions.view', 'RequisitionController', 'GET', NOW(), NOW()),
('Create Requisitions', 'requisitions.create', 'RequisitionController', 'POST', NOW(), NOW()),
('Edit Requisitions', 'requisitions.edit', 'RequisitionController', 'PUT', NOW(), NOW()),
('Delete Requisitions', 'requisitions.delete', 'RequisitionController', 'DELETE', NOW(), NOW()),

('View Store Returns', 'store_returns.view', 'StoreReturnController', 'GET', NOW(), NOW()),
('Create Store Returns', 'store_returns.create', 'StoreReturnController', 'POST', NOW(), NOW()),
('Edit Store Returns', 'store_returns.edit', 'StoreReturnController', 'PUT', NOW(), NOW()),
('Delete Store Returns', 'store_returns.delete', 'StoreReturnController', 'DELETE', NOW(), NOW()),
('Verify Store Returns', 'store_returns.verify', 'StoreReturnController', 'POST', NOW(), NOW()),

('View Damage Reports', 'damage_reports.view', 'DamageReportController', 'GET', NOW(), NOW()),
('Create Damage Reports', 'damage_reports.create', 'DamageReportController', 'POST', NOW(), NOW()),
('Edit Damage Reports', 'damage_reports.edit', 'DamageReportController', 'PUT', NOW(), NOW()),
('Delete Damage Reports', 'damage_reports.delete', 'DamageReportController', 'DELETE', NOW(), NOW()),
('Verify Damage Reports', 'damage_reports.verify', 'DamageReportController', 'POST', NOW(), NOW()),

('View Stock Reports', 'reports.view', 'ReportController', 'GET', NOW(), NOW()),
('View Asset Charts', 'charts.view', 'AssetReportController', 'GET', NOW(), NOW()),

('Verify Damage Reports', 'damage_reports.verify', 'DamageReportController', 'POST', NOW(), NOW()),

('View Work Orders', 'work_orders.view', 'WorkOrderController', 'GET', NOW(), NOW()),
('Assign Work Orders', 'work_orders.assign', 'WorkOrderController', 'POST', NOW(), NOW()),
('Assign Work Orders to Others', 'work_orders.assign_to_other', 'WorkOrderController', 'POST', NOW(), NOW()),
('Technical Close Work Orders', 'work_orders.technical_close', 'WorkOrderController', 'POST', NOW(), NOW()),
('Verify and Close Work Orders', 'work_orders.verify_close', 'WorkOrderController', 'POST', NOW(), NOW()),

('View Forms', 'forms.view', 'FormController', 'GET', NOW(), NOW()),
('Create Forms', 'forms.create', 'FormController', 'POST', NOW(), NOW()),
('Edit Forms', 'forms.edit', 'FormController', 'PUT', NOW(), NOW()),
('Submit Forms', 'forms.submit', 'FormController', 'POST', NOW(), NOW()),

-- System Health Permissions
('View System Health', 'system_health.view', 'SystemHealthController', 'GET', NOW(), NOW()),
('Create System Health', 'system_health.create', 'SystemHealthController', 'POST', NOW(), NOW()),
('Edit System Health', 'system_health.edit', 'SystemHealthController', 'PUT', NOW(), NOW()),
-- System Health Templates
('View System Health Templates', 'system_health.templates.view', 'SystemHealthTemplateController', 'GET', NOW(), NOW()),
('Create System Health Templates', 'system_health.templates.create', 'SystemHealthTemplateController', 'POST', NOW(), NOW()),
('Edit System Health Templates', 'system_health.templates.edit', 'SystemHealthTemplateController', 'PUT', NOW(), NOW()),
('Delete System Health Templates', 'system_health.templates.delete', 'SystemHealthTemplateController', 'DELETE', NOW(), NOW()),
-- System Logs
('View System Logs', 'system_logs.view', 'SystemLogController', 'GET', NOW(), NOW()),
('Create System Logs', 'system_logs.create', 'SystemLogController', 'POST', NOW(), NOW()),
-- Log history view (separate permission to control access to the Log History page)
('View System Log History', 'system_logs.history.view', 'SystemLogController', 'GET', NOW(), NOW()),

('View Admin Roster', 'roster.view_admin', 'RosterController', 'GET', NOW(), NOW()),
('Manage Shift Templates', 'roster.templates.manage', 'RosterController', 'GET', NOW(), NOW()),
('Process Swap Requests', 'roster.requests.manage', 'SwapController', 'GET', NOW(), NOW()),
('View Calendar', 'roster.calendar.view', 'RosterController', 'GET', NOW(), NOW()),
-- Actions
('Assign Roster Users', 'roster.assign', 'RosterController', 'POST', NOW(), NOW()),
('Generate Roster Slots', 'roster.generate', 'RosterController', 'POST', NOW(), NOW()),
('Bulk Propagate Roster', 'roster.bulk_propagate', 'RosterController', 'POST', NOW(), NOW()),
-- User Views
('View Personal Schedule', 'roster.my_schedule', 'RosterController', 'GET', NOW(), NOW()),
('Request Shift Swap', 'roster.swap_request', 'SwapController', 'POST', NOW(), NOW()),

('View Work Order Templates', 'work_orders.templates.view', 'WorkOrderTemplateController', 'GET', NOW(), NOW()),
('Create Work Order Templates', 'work_orders.templates.create', 'WorkOrderTemplateController', 'POST', NOW(), NOW()),
('Edit Work Order Templates', 'work_orders.templates.edit', 'WorkOrderTemplateController', 'PUT', NOW(), NOW()),
('Delete Work Order Templates', 'work_orders.templates.delete', 'WorkOrderTemplateController', 'DELETE', NOW(), NOW()),
('View Settings', 'settings.view', 'SettingsController', 'GET', NOW(), NOW()),
('View Global Configurations', 'global_configurations.view', 'GlobalConfigurationController', 'GET', NOW(), NOW()),
('Edit Global Configurations', 'global_configurations.edit', 'GlobalConfigurationController', 'POST', NOW(), NOW())
ON CONFLICT (permission_key) DO NOTHING;

-- Re-assign All Permissions to Admin Role (to include new ones)
INSERT INTO public.role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM public.roles r, public.permissions p
WHERE r.name = 'Admin'
ON CONFLICT (role_id, permission_id) DO NOTHING;

INSERT INTO public.global_configurations (key, value) VALUES
('auto_shift_generation', 'false'),
('digit_padding', '6'),
('forced_maintenance', 'false'),
('wo_deadline_days', '7');

INSERT INTO public.site_configs (mqttip, mqttport, enable_encryption, mqttusername, mqttpassword)
VALUES ('192.168.100.52', 1883, FALSE, 'cmms_user', 'password');

-- ... existing SQL statements ...
-- Defines the blueprint of a shift and its validity period
CREATE TABLE IF NOT EXISTS public.shift_templates (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) UNIQUE NOT NULL,
    start_time VARCHAR(5) NOT NULL,
    end_time VARCHAR(5) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    remote_reference_id VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL
);

-- 2. Table: shift_requirements
-- Links templates to roles and defines how many people are needed
CREATE TABLE IF NOT EXISTS public.shift_requirements (
    id SERIAL PRIMARY KEY,
    shift_template_id INTEGER NOT NULL REFERENCES public.shift_templates(id) ON DELETE CASCADE,
    role_id INTEGER NOT NULL REFERENCES public.roles(id) ON DELETE CASCADE,
    count INTEGER NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table: rosters
-- Represents the actual "Slots". user_id is NULLABLE to allow empty generated slots.
CREATE TABLE IF NOT EXISTS public.rosters (
    id SERIAL PRIMARY KEY,
    user_id INTEGER DEFAULT NULL REFERENCES public.users(id) ON DELETE SET NULL,
    date DATE NOT NULL,
    shift_id INTEGER NOT NULL REFERENCES public.shift_templates(id) ON DELETE CASCADE,
    role_id INTEGER NOT NULL REFERENCES public.roles(id) ON DELETE CASCADE,
    duty TEXT DEFAULT 'General Duty',
    remote_reference_id VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL
);

-- 4. Enum and Table: shift_change_requests
DO $$ BEGIN
    CREATE TYPE public.shift_status_enum AS ENUM ('PENDING', 'APPROVED', 'REJECTED');
EXCEPTION
    WHEN duplicate_object THEN null;
END $$;

CREATE TABLE IF NOT EXISTS public.shift_change_requests (
    id SERIAL PRIMARY KEY,
    requester_id INTEGER NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    roster_id INTEGER NOT NULL REFERENCES public.rosters(id) ON DELETE CASCADE,
    target_shift_id INTEGER REFERENCES public.shift_templates(id) ON DELETE CASCADE,
    swap_with_roster_id INTEGER DEFAULT NULL REFERENCES public.rosters(id) ON DELETE CASCADE,
    reason TEXT NOT NULL,
    status public.shift_status_enum DEFAULT 'PENDING',
    admin_comment TEXT,
    remote_reference_id VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL
);

-- Create index for performance on date-based queries
CREATE INDEX IF NOT EXISTS idx_roster_date ON public.rosters(date);


-- Insert Technician Role
INSERT INTO public.roles (name, description, created_at, updated_at)
VALUES ('Technician', 'Technician with limited access', NOW(), NOW())
ON CONFLICT (name) DO NOTHING;

-- Assign Specific Permissions to Technician Role
INSERT INTO public.role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM public.roles r, public.permissions p
WHERE r.name = 'Technician' AND p.permission_key IN (
    'work_orders.view',
    'work_orders.technical_close'
)
ON CONFLICT (role_id, permission_id) DO NOTHING;

-- Insert First Technician User
INSERT INTO public.users (name, display_name, email, password, created_at, updated_at)
VALUES ('Technician User', 'Technician', 'tech@biticonic.com', '$2a$10$3yv.HH9jLEjDv32p9kO3RubJ7AApbPZY775zjoemGNftBrhSt.8.G', NOW(), NOW())
ON CONFLICT (email) DO NOTHING;

-- Assign Role to First Technician
INSERT INTO public.user_roles (user_id, role_id)
SELECT u.id, r.id
FROM public.users u, public.roles r
WHERE u.email = 'tech@biticonic.com' AND r.name = 'Technician'
ON CONFLICT (user_id, role_id) DO NOTHING;

-- Insert Second Technician User
INSERT INTO public.users (name, display_name, email, password, created_at, updated_at)
VALUES ('Technician User Two', 'Technician Two', 'tech2@biticonic.com', '$2a$10$3yv.HH9jLEjDv32p9kO3RubJ7AApbPZY775zjoemGNftBrhSt.8.G', NOW(), NOW())
ON CONFLICT (email) DO NOTHING;

-- Assign Role to Second Technician
INSERT INTO public.user_roles (user_id, role_id)
SELECT u.id, r.id
FROM public.users u, public.roles r
WHERE u.email = 'tech2@biticonic.com' AND r.name = 'Technician'
ON CONFLICT (user_id, role_id) DO NOTHING;

-- Seed Assets
INSERT INTO public.assets (asset_name, description, location_id, asset_condition, asset_type_id) VALUES
('Main Generator', 'Primary power generator', 2, 'active', 3),
('Site Truck', 'Ford Ranger for site transport', 2, 'active', 2),
('IT Server', 'Main application server', 1, 'active', 1);



-- Seed Work Order Templates
INSERT INTO public.work_order_templates (title, description, location_id, asset_id, schedule_interval, instructions, safety_measures) VALUES
('Monthly Generator Check', 'Routine monthly checkup of the main generator.', 2, 1, 30, 'Check fuel levels, oil, and run for 15 minutes.', 'Ensure generator is off before inspection.'),
('Weekly Vehicle Inspection', 'Inspect all site vehicles for safety and maintenance.', 2, 2, 7, 'Check tires, brakes, and fluid levels.', 'Use wheel chocks and wear gloves.'),
('Quarterly IT Server Maintenance', 'Clean and inspect IT servers.', 1, 3, 90, 'Check for dust, ensure cooling is optimal.', 'Disconnect power before opening server racks.');

-- Seed Preventive Work Orders
-- Assuming user with ID 1 is the admin/scheduler, user with ID 2 is the first technician, and user with ID 3 is the second technician

-- Assign one work order to user 1, two to user 2, one to user 3
INSERT INTO public.preventive_work_order (template_id, scheduled_by, assigned_to, assigned_by, status, schedule_start_date, created_at, updated_at) VALUES
    (1, 1, 1, 1, 'in-progress', NOW() + INTERVAL '1 day', NOW() - INTERVAL '10 days', NOW() - INTERVAL '10 days'),    -- Assigned to user 1 (OVERDUE - 10 days old)
    (2, 1, 2, 1, 'in-progress', NOW() + INTERVAL '2 day', NOW() - INTERVAL '5 days', NOW() - INTERVAL '5 days'),    -- Assigned to user 2 (APPROACHING - 5 days old)
    (3, 1, 2, 1, 'created', NOW() + INTERVAL '3 day', NOW(), NOW()),    -- Assigned to user 2 (NEW - just created)
    (1, 1, 3, 1, 'created', NOW() + INTERVAL '4 day', NOW(), NOW());    -- Assigned to user 3 (NEW - just created)


INSERT INTO public.preventive_work_order (template_id, scheduled_by, status, created_at, updated_at) VALUES
(1, 1, 'scheduled', NOW(), NOW()),
(2, 1, 'scheduled', NOW(), NOW()),
(3, 1, 'scheduled', NOW(), NOW());

-- Seed Forms
INSERT INTO public.forms (name, description, fields, version, created_by_id, created_at, updated_at) VALUES
('Generator Inspection Checklist', 'A checklist for the monthly generator inspection', '{"rows":[[{"type":"input","inputType":"text","label":"Technician Name","name":"technician_name","required":true}],[{"type":"input","inputType":"number","label":"Fuel Level (%)","name":"fuel_level","required":true}],[{"type":"input","inputType":"select","label":"Visual Inspection","name":"visual_inspection","required":true,"options":["No Leaks","Minor Leak","Major Leak"]}],[{"type":"input","inputType":"checkbox","label":"Safety Checks","name":"safety_checks","required":false,"options":["Area Secured","Fire Extinguisher Present","Emergency Stop Tested"]}],[{"type":"input","inputType":"textarea","label":"Comments","name":"comments","required":false}]]}', 1, 1, NOW(), NOW()),
('Vehicle Inspection Form', 'Weekly vehicle safety and maintenance checklist', '{"rows":[[{"type":"input","inputType":"text","label":"Inspector Name","name":"inspector_name","required":true}],[{"type":"input","inputType":"text","label":"Vehicle Plate Number","name":"plate_number","required":true}],[{"type":"input","inputType":"number","label":"Odometer Reading","name":"odometer","required":true}],[{"type":"input","inputType":"decimal","label":"Fuel Cost","name":"fuel_cost","required":false,"step":"0.01"}],[{"type":"input","inputType":"date","label":"Inspection Date","name":"inspection_date","required":true}],[{"type":"input","inputType":"select","label":"Tire Condition","name":"tire_condition","required":true,"options":["Good","Fair","Poor","Needs Replacement"]}],[{"type":"input","inputType":"select","label":"Brake Condition","name":"brake_condition","required":true,"options":["Good","Fair","Needs Service"]}],[{"type":"input","inputType":"checkbox","label":"Fluid Checks","name":"fluid_checks","required":false,"options":["Engine Oil","Brake Fluid","Coolant","Windshield Washer"]}],[{"type":"input","inputType":"textarea","label":"Additional Notes","name":"notes","required":false}]]}', 1, 1, NOW(), NOW()),
('IT Server Maintenance Log', 'Quarterly server maintenance checklist', '{"rows":[[{"type":"input","inputType":"text","label":"Technician Name","name":"tech_name","required":true}],[{"type":"input","inputType":"date","label":"Maintenance Date","name":"maint_date","required":true}],[{"type":"input","inputType":"number","label":"Server Temperature (°C)","name":"temperature","required":true}],[{"type":"input","inputType":"select","label":"Dust Level","name":"dust_level","required":true,"options":["Clean","Light","Moderate","Heavy"]}],[{"type":"input","inputType":"checkbox","label":"Tasks Completed","name":"tasks","required":false,"options":["Cleaned Fans","Checked Cooling","Updated Firmware","Verified Backups","Cable Management"]}],[{"type":"input","inputType":"textarea","label":"Issues Found","name":"issues","required":false}]]}', 1, 1, NOW(), NOW());

-- Link Forms to Work Order Templates through template_items
INSERT INTO public.template_items (template_id, item_type, item_id, notes) VALUES
(1, 'form', 1, 'Complete this checklist during generator inspection'),
(2, 'form', 2, 'Required for all vehicle inspections'),
(3, 'form', 3, 'Quarterly maintenance documentation');

-- Seed Work Order Forms (link forms to work orders for testing)
-- This creates entries so that forms appear on work orders
INSERT INTO public.work_order_forms (work_order_id, form_id, form_version, is_required, data, created_at, updated_at) VALUES
(1, 1, 1, true, '{}', NOW(), NOW()),
(2, 2, 1, true, '{}', NOW(), NOW()),
(3, 3, 1, true, '{}', NOW(), NOW());

-- Update work orders status to in-progress (preserve assigned users from initial inserts)
UPDATE public.preventive_work_order SET status = 'in-progress' WHERE id IN (1, 2, 3);

-- Main Corrective Work Order Table
CREATE TABLE IF NOT EXISTS public.corrective_work_order (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    observed_by_id INTEGER REFERENCES public.users(id),
    fault_date TIMESTAMP NOT NULL,
    priority VARCHAR(50),
    assigned_to_id INTEGER REFERENCES public.users(id),
    location_id INTEGER REFERENCES public.locations(id),
    sub_location_id INTEGER REFERENCES public.locations(id),
    asset_id INTEGER REFERENCES public.assets(id),
    description TEXT,
    instruction TEXT,
    safety_measures TEXT,
    status VARCHAR(50) DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP
);

-- Resource: Consumables
CREATE TABLE IF NOT EXISTS public.corrective_work_order_consumables (
    id SERIAL PRIMARY KEY,
    work_order_id INTEGER REFERENCES public.corrective_work_order(id) ON DELETE CASCADE,
    consumable_id INTEGER REFERENCES public.consumables(id),
    qty INTEGER DEFAULT 1
);

-- Resource: Extra Items (used as spare parts for corrective work orders)
CREATE TABLE IF NOT EXISTS public.corrective_work_order_spares (
    id SERIAL PRIMARY KEY,
    work_order_id INTEGER REFERENCES public.corrective_work_order(id) ON DELETE CASCADE,
    extra_item_id INTEGER REFERENCES public.extra_items(id),
    qty INTEGER DEFAULT 1
);

-- Resource: Tackles
CREATE TABLE IF NOT EXISTS public.corrective_work_order_tackles (
    id SERIAL PRIMARY KEY,
    work_order_id INTEGER REFERENCES public.corrective_work_order(id) ON DELETE CASCADE,
    tackle_id INTEGER REFERENCES public.tackles(id),
    qty INTEGER DEFAULT 1
);

CREATE TABLE IF NOT EXISTS public.media (
    id SERIAL PRIMARY KEY,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(100),
    url TEXT NOT NULL,
    mediaable_id INTEGER NOT NULL,
    mediaable_type VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP
);
CREATE INDEX idx_media_mediaable ON public.media (mediaable_type, mediaable_id);


ALTER TABLE public.corrective_work_order ADD COLUMN IF NOT EXISTS technical_close_date TIMESTAMP;
ALTER TABLE public.corrective_work_order ADD COLUMN IF NOT EXISTS closed_by_id INTEGER REFERENCES public.users(id);
ALTER TABLE public.corrective_work_order ADD COLUMN IF NOT EXISTS close_date TIMESTAMP;
ALTER TABLE public.corrective_work_order ADD COLUMN IF NOT EXISTS rejected_by_id INTEGER REFERENCES public.users(id);
ALTER TABLE public.corrective_work_order ADD COLUMN IF NOT EXISTS rejected_at TIMESTAMP;
ALTER TABLE public.corrective_work_order ADD COLUMN IF NOT EXISTS rejection_reason TEXT;
ALTER TABLE public.corrective_work_order ADD COLUMN IF NOT EXISTS assigned_by_id INTEGER REFERENCES public.users(id);

-- Corrective Work Order Forms Table
CREATE TABLE IF NOT EXISTS public.corrective_work_order_forms (
    id SERIAL PRIMARY KEY,
    corrective_wo_id INTEGER NOT NULL REFERENCES public.corrective_work_order(id),
    form_id INTEGER NOT NULL REFERENCES public.forms(id),
    form_version INTEGER,
    is_required BOOLEAN DEFAULT TRUE,
    data JSONB NOT NULL DEFAULT '{}',
    submitted_by_id INTEGER REFERENCES public.users(id),
    submitted_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

CREATE INDEX IF NOT EXISTS idx_corrective_wo_forms_corrective_wo ON public.corrective_work_order_forms(corrective_wo_id);
CREATE INDEX IF NOT EXISTS idx_corrective_wo_forms_form ON public.corrective_work_order_forms(form_id);


-- Manpower Details for Corrective Work Orders

ALTER TABLE public.manpower_details ADD COLUMN IF NOT EXISTS work_order_type VARCHAR(50) DEFAULT 'preventive';

-- Update existing records to have the correct type
UPDATE public.manpower_details SET work_order_type = 'preventive' WHERE work_order_type IS NULL;

-- Create a separate table for corrective manpower if needed,
-- or update the existing manpower_details to support both types
-- Since work_order_id could conflict, we'll use the same table with type distinction

-- Use single manpower table for both preventive and corrective entries
-- Add a corrective FK for corrective work orders
ALTER TABLE public.manpower_details ADD COLUMN IF NOT EXISTS corrective_work_order_id INTEGER REFERENCES public.corrective_work_order(id);
CREATE INDEX IF NOT EXISTS idx_manpower_corrective_work_order ON public.manpower_details(corrective_work_order_id);

-- Cleanup: drop legacy corrective manpower table if present
DROP TABLE IF EXISTS public.manpower_details_corrective;

-- Ensure work_order_type column exists (already added above)
ALTER TABLE public.manpower_details ADD COLUMN IF NOT EXISTS work_order_type VARCHAR(50) DEFAULT 'preventive';
UPDATE public.manpower_details SET work_order_type = 'preventive' WHERE work_order_type IS NULL;

-- Update corrective_work_order_consumables table name (currently uses incorrect table name in model)
-- The model references "corrective_work_order_consumables" but should be "corrective_work_order_consumables"
-- Actually looking at the model, the table name is set via TableName() function

-- Add indices for better performance on corrective work order queries
CREATE INDEX IF NOT EXISTS idx_corrective_work_order_status ON public.corrective_work_order(status);
CREATE INDEX IF NOT EXISTS idx_corrective_work_order_assigned_to ON public.corrective_work_order(assigned_to_id);
CREATE INDEX IF NOT EXISTS idx_corrective_work_order_fault_date ON public.corrective_work_order(fault_date);
CREATE INDEX IF NOT EXISTS idx_corrective_work_order_created_at ON public.corrective_work_order(created_at);

-- Add index for corrective_work_order_consumables
CREATE INDEX IF NOT EXISTS idx_corrective_wo_consumables_work_order ON public.corrective_work_order_consumables(work_order_id);
CREATE INDEX IF NOT EXISTS idx_corrective_wo_consumables_consumable ON public.corrective_work_order_consumables(consumable_id);

-- Add index for corrective_work_order_spares
CREATE INDEX IF NOT EXISTS idx_corrective_wo_spares_work_order ON public.corrective_work_order_spares(work_order_id);
CREATE INDEX IF NOT EXISTS idx_corrective_wo_spares_extra_item ON public.corrective_work_order_spares(extra_item_id);

-- Add index for corrective_work_order_tackles
CREATE INDEX IF NOT EXISTS idx_corrective_wo_tackles_work_order ON public.corrective_work_order_tackles(work_order_id);
CREATE INDEX IF NOT EXISTS idx_corrective_wo_tackles_tackle ON public.corrective_work_order_tackles(tackle_id);

-- Add media table index for corrective work orders
CREATE INDEX IF NOT EXISTS idx_media_corrective_wo ON public.media(mediaable_id, mediaable_type) WHERE mediaable_type = 'corrective_work_order';

--
-- auth_token
---
CREATE TABLE public.auth_tokens (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    token TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL
);

ALTER TABLE public.auth_tokens OWNER TO hydropower;

-- Add missing revoked column required by the Go model
ALTER TABLE public.auth_tokens ADD COLUMN IF NOT EXISTS revoked BOOLEAN DEFAULT FALSE;

--
-- Name: auth_tokens idx_auth_tokens_token; Type: INDEX; Schema: public; Owner: hydropower
--
CREATE INDEX idx_auth_tokens_token ON public.auth_tokens(token);
CREATE INDEX idx_auth_tokens_user_id ON public.auth_tokens(user_id);



-- AuditLog Table (tracks Edit and Delete actions only)
CREATE TABLE IF NOT EXISTS public.audit_logs (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES public.users(id),
    user_name VARCHAR(255) NOT NULL,
    action VARCHAR(50) NOT NULL CHECK (action IN ('UPDATE', 'DELETE')),
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sync BOOLEAN DEFAULT FALSE,
    remote_reference_id VARCHAR(255) NULL
);

-- Indices for audit log queries
CREATE INDEX IF NOT EXISTS idx_audit_logs_user_id ON public.audit_logs(user_id);
CREATE INDEX IF NOT EXISTS idx_audit_logs_created_at ON public.audit_logs(created_at);
CREATE INDEX IF NOT EXISTS idx_audit_logs_action ON public.audit_logs(action);

-- Trigger for audit_logs
CREATE TRIGGER update_audit_logs_created_at BEFORE UPDATE ON public.audit_logs FOR EACH ROW EXECUTE FUNCTION public.update_updated_at_column();

-- Seed Generator Assets
INSERT INTO public.assets (asset_name, description, location_id, asset_condition, asset_type_id) VALUES
('U#1 Generator', 'Unit 1 Generator', 2, 'active', 3),
('U#2 Generator', 'Unit 2 Generator', 2, 'active', 3),
('U#3 Generator', 'Unit 3 Generator', 2, 'active', 3),
('U#4 Generator', 'Unit 4 Generator', 2, 'active', 3);

-- Seed System Health Template (KPI Log Blueprint)
INSERT INTO public.system_health_templates (name, description, fields, version, created_by_id, created_at, updated_at) VALUES
('Energy Metering', 'Key Performance Information form for generator energy metering', '{"rows":[[{"type":"static","content":"R-PHASE CURRENT"},{"type":"input","inputType":"decimal","label":"R-PHASE CURRENT","name":"r_phase_current","required":false},{"type":"static","content":"Ampere"}],[{"type":"static","content":"Y-PHASE CURRENT"},{"type":"input","inputType":"decimal","label":"Y-PHASE CURRENT","name":"y_phase_current","required":false},{"type":"static","content":"Ampere"}],[{"type":"static","content":"B-PHASE CURRENT"},{"type":"input","inputType":"decimal","label":"B-PHASE CURRENT","name":"b_phase_current","required":false},{"type":"static","content":"Ampere"}],[{"type":"static","content":"RY PHASE CURRENT"},{"type":"input","inputType":"decimal","label":"RY PHASE CURRENT","name":"ry_phase_current","required":false},{"type":"static","content":"KV"}]]}', 1, 1, NOW(), NOW());

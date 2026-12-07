-- Run this migration once against the existing PostgreSQL database.
-- Product-specific additional cost is separate from cost_price so gross and
-- net profit can be recorded per unit sold.
ALTER TABLE products
    ADD COLUMN IF NOT EXISTS additional_cost NUMERIC(14, 2) NOT NULL DEFAULT 0;

ALTER TABLE sales
    ADD COLUMN IF NOT EXISTS unit_additional_cost NUMERIC(14, 2) NOT NULL DEFAULT 0;

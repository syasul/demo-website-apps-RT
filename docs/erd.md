# ERD Inti — RT Pro

```mermaid
erDiagram
    PLANS ||--o{ TENANTS : "has"
    TENANTS ||--o{ TENANTS : "parent_tenant_id (RW->RT)"
    TENANTS ||--o{ SUBSCRIPTIONS : "subscribes"
    TENANTS ||--o{ USERS : "employs/registers"
    TENANTS ||--o{ HOUSEHOLDS : "owns"
    TENANTS ||--o{ RESIDENTS : "owns"
    HOUSEHOLDS ||--o{ RESIDENTS : "contains"
    RESIDENTS ||--o{ RESIDENT_MUTATIONS : "logs"
    LETTER_TYPES ||--o{ LETTER_REQUESTS : "categorizes"
    RESIDENTS ||--o{ LETTER_REQUESTS : "requests"
    LETTER_REQUESTS ||--o{ LETTER_APPROVALS : "tracks"
    HOUSEHOLDS ||--o{ INVOICES : "billed"
    FEE_TYPES ||--o{ INVOICES : "generates"
    INVOICES ||--o{ PAYMENTS : "paid_via"
    CASH_ACCOUNTS ||--o{ CASH_TRANSACTIONS : "records"
    TENANTS ||--o{ ANNOUNCEMENTS : "publishes"
    TENANTS ||--o{ EVENTS : "hosts"
    EVENTS ||--o{ EVENT_ATTENDANCES : "rsvp"
    TENANTS ||--o{ COMPLAINTS : "receives"
    COMPLAINTS ||--o{ COMPLAINT_COMMENTS : "discusses"
```

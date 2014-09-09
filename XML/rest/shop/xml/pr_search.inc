<?xml version="1.0" encoding="UTF-8" ?>
<!DOCTYPE pr_search [
    <!ELEMENT id (#PCDATA)>
    <!ELEMENT update_date (#PCDATA)>
    <!ELEMENT orders (basic_order)>
    <!ELEMENT basic_order (#PCDATA)>
@ENTITY_DATA
]>
<pr_search>
    <id>@ID</id>
    <unique_id>@UNIQUE_ID</unique_id>
    <update_date>@DATE</update_date>
@ENTITY_WORD
</pr_search>
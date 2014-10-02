<?xml version="1.0" encoding="UTF-8" ?>
<!DOCTYPE rs_search [
    <!ELEMENT id (#PCDATA)>
    <!ELEMENT update_date (#PCDATA)>
    <!ELEMENT orders (basic_order)>
    <!ELEMENT basic_order (#PCDATA)>
    <!ELEMENT orders (cat_order)>
    <!ELEMENT cat_order (#PCDATA)>
@ENTITY_DATA
]>
<rs_search>
    <id>@ID</id>
    <unique_id>@UNIQUE_ID</unique_id>
    <update_date>@DATE</update_date>
    <orders>
        <basic_order>@ORDER</basic_order>
        <cat_order>@CAT_ORDER</cat_order>
    </orders>
    <ranking_order>
        <trend>@RNK_TREND</trend>
        <points>@RNK_POINT</points>
        <points_pref>@RNK_PPREF</points_pref>
    </ranking_order>
@ENTITY_WORD
</rs_search>

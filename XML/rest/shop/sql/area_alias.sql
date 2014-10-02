SELECT
 WID,
 LANG,
 NAME,
 REGISTDATE,
 UPDATEDATE
 FROM common.word_names
 WHERE (@WHERE)
 and SUBSTR(WID,  1,  4) = 'AREA'
 and SUBSTR(LANG, 1,  5) = 'ALIAS'

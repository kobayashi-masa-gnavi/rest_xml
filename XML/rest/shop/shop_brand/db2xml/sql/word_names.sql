SELECT
 WID,
 LANG,
 NAME,
 REGISTDATE,
 UPDATEDATE
 FROM common.word_names
 WHERE (@WHERE)
 and LANG = 'JP'

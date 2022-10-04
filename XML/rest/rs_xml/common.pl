package common;

#======================================
# shopにエントリーが入ってくるので
# 弾くIDリストを作成
#======================================
sub getNonMemberList{
    print STDERR localtime() . "getNonMemberList : start\n";
    my ($db) = @_;
    print STDERR "########## テスト中 ##########\n";

    my $returnVal;

    my $sql = "
          /* エントリー掲出中 */
           SELECT
             DISTINCT ID AS SID
           FROM
             RESTAURANT.SHOP
           WHERE EXISTS (
            SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT006' AND STATE = 'A'
           )
           AND EXISTS (
            SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='PRO00101' AND STATE = 'A'
           )
           AND NOT EXISTS(
            SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='PRO00201' AND STATE = 'A'
           )
           AND NOT EXISTS(
             SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT00501' AND STATE = 'A'
           )
           AND NOT EXISTS(
             SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT00701' AND 
             STATE = 'A'
           )
           AND NOT EXISTS(
             SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT01901' AND STATE = 'A'
           )
           AND NOT EXISTS(
             SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT011' AND STATE = 'A'
           )
           /* エントリー非掲出、加盟店非掲出の店舗はGBASEよりエントリーかを判定 */
           UNION
             SELECT
              UNJOINCD
             FROM
              GBASE.EX_REST_TBL
             WHERE
              SHOP_TYPE = '50' AND
              UNJOINCD IN(
                         SELECT
                          ID
                         FROM
                          RESTAURANT.SHOP
                         WHERE NOT EXISTS
                         /* エントリー掲出中 */
                         (
                                 SELECT
                                   DISTINCT ID AS SID
                                 FROM
                                   RESTAURANT.SHOP
                                 WHERE EXISTS (
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT006' AND STATE = 'A'
                                 )
                                 AND EXISTS (
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='PRO00101' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='PRO00201' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT00501' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT00701' AND STATE = 'A'
                                 )
                                AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT01901' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT011' AND STATE = 'A'
                                 )
                         )
                         AND NOT EXISTS(
                         /* 加盟店掲出中 */
                         (
                                 SELECT
                                   DISTINCT ID AS SID
                                 FROM
                                   RESTAURANT.SHOP
                                 WHERE EXISTS (
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT006' AND STATE = 'A'
                                 )
                                 AND EXISTS (
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='PRO00102' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='PRO00202' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT005' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT007' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT019' AND STATE = 'A'
                                 )
                                 AND NOT EXISTS(
                                   SELECT SID FROM COMMON.SHOP_WORD WHERE WID ='CLT011' AND STATE = 'A'
                                 )
                         )
                         )
                         )
               ";

    my $cnt;
    my $st = $db->prepare($sql);
    $st->execute;
    
    while (my $ref = $st->fetchrow_hashref) {
        $cnt++;
        $returnVal->{$ref->{'SID'}} = 1;
    }
    print STDERR localtime() . "select $cnt shops\n";

    print STDERR localtime() . "getNonMemberList : end\n";
    
    return $returnVal;
}




1;

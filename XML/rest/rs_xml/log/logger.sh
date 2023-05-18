# ログ出力 第一引数：level, 第二引数：message
createLog(){
    nowtime=`date "+%Y-%m-%d %T"`
    echo -e "time:${nowtime}\tservice_id:${serviceId}\tlevel:$1\thost:${hostname}\tpid:$$\tuser:${username}\tservice_detail:${pname}\ttype:batch\tmessage:${*:2}" >> ${app_log_file}
}
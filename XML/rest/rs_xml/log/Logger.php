<?php
class Logger
{
    /** サービスID */
    const SERVICE_ID = '00122';

    /** ログを出力するアプリのタイプ */
    const TYPE = 'batch';

    /** アプリケーションログディレクトリ */
    const APP_LOG_FILE_DIR = '/home/log/php_app/';

    /** アプリケーションログファイル名 */
    const LOG_FILE_NAME =  'application_%s.log';

    /** バッチ特定用のサービス名 */
    private $serviceDetail;

    /** 実行ユーザー名 */
    private $userName;

    /** アプリケーションログ出力先 */
    private $logFilePath;

    /** ホスト名 */
    private $host;

    /** プロセス番号 */
    private $pid;

    /**
     * コンストラクタ
     * 
     * @param string $serviceDetail バッチ特定用のサービス名
     */
    public function __construct($serviceDetail = "")
    {
        $this->serviceDetail = $serviceDetail;
        $this->host = php_uname('n');
        $this->pid = getmypid();
        $user = posix_getpwuid(posix_geteuid());
        $this->userName = $user['name'];
        $this->logFilePath = self::APP_LOG_FILE_DIR . sprintf(self::LOG_FILE_NAME, $this->userName);
    }
    
    /**
     * errorレベルのログを出力
     *
     * @param string $message ログメッセージ
     * @return void
     */
    public function error($message)
    {
        $this->log(__FUNCTION__,  $message);
    }
    
    /**
     * warningレベルのログを出力
     *
     * @param  string $message ログメッセージ
     * @return void
     */
    public function warning($message)
    {
        $this->log(__FUNCTION__,  $message);
    }
    
    /**
     * infoレベルのログを出力
     *
     * @param  string $message
     * @return void
     */
    public function info($message)
    {
        $this->log(__FUNCTION__, $message);
    }
    
    /**
     * ログ出力用のメソッド
     *
     * @param  string $level
     * @param  string $message
     * @return void
     */
    private function log($level,  $message)
    {
        $logContent = $this->getLogContent($level, $message);

        // ログ出力
        file_put_contents($this->logFilePath, $logContent, FILE_APPEND | LOCK_EX);
    }

    /**
     * ログの中身をTSV形式で生成
     * 
     * @param string $level ログレベル
     * @param string $message メッセージ
     * @return string TSV形式のログ出力内容
     */
    private function getLogContent($level, $message)
    {
        // ログフォーマット
        $logFormat  = "time:%s\tservice_id:%s\tlevel:%s\thost:%s\tpid:%s\tuser:%s\tservice_detail:%s\ttype:%s\tmessage:%s";

        $messageContent = preg_replace('/\n|\r|\r\n|\t/', ' ', $message);
        $args = array(
            date('Y-m-d H:i:s'),
            self::SERVICE_ID,
            $level,
            $this->host,
            $this->pid,
            $this->userName,
            $this->serviceDetail,
            self::TYPE,
            $messageContent,
        );

        $logFormat .= "\n";
        return vsprintf($logFormat, $args);
    }
}
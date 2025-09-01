грубая конвертация стандартного  access_log от nginx в tsv файл.
как пользоваться
php ./convert.php /path/to/access_log >access_log.tsv

#### загрузка результата  в  clickhouse
clickhouse-client -q "INSERT INTO nginxdb.access_log FORMAT TabSeparated " < tsv/access_log.tsv


#### структура таблицы куда загружаются данные

CREATE TABLE nginxdb.access_log_2
(
    `RemoteAddr` String,
    `Client` String,
    `RemoteUser` String,
    `TimeLocal` DateTime,
    `RequestMethod` String,
    `Request` String,
    `Status` Int32,
    `BytesSent` Int32
)
ENGINE = MergeTree
ORDER BY tuple()
SETTINGS index_granularity = 8192 


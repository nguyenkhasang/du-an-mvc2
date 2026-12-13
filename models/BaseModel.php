<?php 
#[AllowDynamicProperties]
class BaseModel
{
	function __construct()
	{
		$configPath = __DIR__ . '/../services/database.local.php';
		$config = is_file($configPath) ? require $configPath : [];
		$host = getenv('MVC_DB_HOST') ?: ($config['host'] ?? '127.0.0.1');
		$port = getenv('MVC_DB_PORT') ?: ($config['port'] ?? '3306');
		$database = getenv('MVC_DB_NAME') ?: ($config['database'] ?? 'mvc');
		$username = getenv('MVC_DB_USER') ?: ($config['user'] ?? '');
		$password = getenv('MVC_DB_PASSWORD');
		if ($username === '') {
			throw new RuntimeException('Chưa cấu hình kết nối cơ sở dữ liệu.');
		}
		$dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $database . ';charset=utf8mb4';
		$this->conn = new PDO($dsn, $username, $password === false ? ($config['password'] ?? '') : $password, [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_EMULATE_PREPARES => false,
		]);
	}
	public static function all()
	{
		$model=new static();
		$query = "select * from $model->tableName";
		$stmt = $model->conn->prepare($query);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_CLASS, get_class());

	}
	public static function allpage($arr)
	{
		$model=new static();
		$query = "select * from $model->tableName ORDER BY $arr[0] ASC LIMIT $arr[1],$arr[2]";
		$stmt = $model->conn->prepare($query);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_CLASS, get_class());

	}
	public static function Where($arr)
	{
		$model=new static();
		$model->queryBuilder="select * from $model->tableName where $arr[0] $arr[1] " . $model->conn->quote($arr[2]);
		return $model;
	}
	public static function Wherelimit($arr)
	{
		$model=new static();
		$model->queryBuilder="select * from $model->tableName where $arr[0] $arr[1] " . $model->conn->quote($arr[2]) . " $arr[3]";
		return $model;
	}
	public function first(){
 		$stmt = $this->conn->prepare($this->queryBuilder);
		$stmt->execute();
		$result = $stmt->fetchAll(PDO::FETCH_CLASS, get_class($this));
		return $result;
 	}
 	public function insert($arr){
		$this->queryBuilder = "insert into $this->tableName ";
		$cols = " (";
		$vals = " (";
		foreach ($arr as $key => $value) {
			$cols .= " $key,";
			$vals .= " :$key,";
		}

		$cols = rtrim($cols, ',');
		$vals = rtrim($vals, ',');

		$cols .= ") ";
		$vals .= ") ";

		$this->queryBuilder .= $cols . ' values ' . $vals;

		$stmt = $this->conn
					->prepare($this->queryBuilder);
		foreach ($arr as $key => &$value) {
			$stmt->bindParam(":$key", $value);
		}
		$stmt->execute();

	}	
	static function find($id)
	{
		$model = new static();
		$model->queryBuilder = "select * from $model->tableName where id = :id";
		$stmt = $model->conn->prepare($model->queryBuilder);
		$stmt->execute(['id' => $id]);
		$rs = $stmt->fetchAll(PDO::FETCH_CLASS, get_class($model));
		if(count($rs) > 0){
			return $rs[0];
		}

		return $rs;
	}
	public function getcate()
	{
		 $cate_id= $this->cate_id;
		 $model = new static();
		$model->queryBuilder = "select * from categories where id = $cate_id";
		$stmt = $model->conn->prepare($model->queryBuilder);
		$stmt->execute();
		$rss = $stmt->fetchAll(PDO::FETCH_CLASS, get_class());
		return $rss;

	}
	public function deletes()
	{
		$stmt = $this->conn->prepare("delete from $this->tableName where id = :id");
		return $stmt->execute(['id' => $this->id]);
	}
	public function update($arr)
	{
		$this->queryBuilder = "update $this->tableName set ";
		
		foreach ($arr as $key => $value) {
			if ($key !== 'id') {
				$this->queryBuilder .= " $key = :$key,";
			}
		}

		$this->queryBuilder = rtrim($this->queryBuilder, ',');
		$this->queryBuilder .= " where id = :id";

		return $this->conn->prepare($this->queryBuilder)->execute($arr);
	}
	public static function CountColTab($arr)
	{
		$model=new static;
		$queryBuilder= "SELECT COUNT($arr[0]) FROM $model->tableName ";
		$stmt = $model->conn->prepare($queryBuilder);
		$stmt->execute();
		return $stmt->fetchColumn();

	}
	}
 ?>

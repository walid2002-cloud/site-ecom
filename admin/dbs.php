<?php

class mysconnect
{
	
private $hostname;
private $dbname;
private $username;
private $passwd;


	public function myconnections(){
		$this->hostname="localhost";
		$this->dbname="maroc_pc";
		$this->username="root";
		$this->passwd="";
		try {
		$dbconnect= new PDO("mysql:host=".$this->hostname.";dbname=".$this->dbname.";",$this->username,$this->passwd);
        $dbconnect->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        return $dbconnect;
			
		} catch (PDOException $e) {
			echo "failure to access".$e->getMessage();
			rollback();
		}
	}
}


$connect = new mysconnect();
$connect->myconnections();

?>
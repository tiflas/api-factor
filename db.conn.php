<?php
    class FactorSeguridadInge{
    	
    	private static $db_host = "bh6nrkfgzwhkhdsrfiql-mysql.services.clever-cloud.com";
    	private static $db_name = "bh6nrkfgzwhkhdsrfiql";
    	private static $db_user = "uuew6b9qwurfhgnq";
    	private static $db_pass = "AGpneUExsH38AXlrhoJU";

    	private static $cont = null;

		public static function connect(){

			if(self::$cont == null){

				try{

					self::$cont = new PDO("mysql:host=".self::$db_host.";"."dbname=".self::$db_name, self::$db_user, self::$db_pass);

					self::$cont-> exec("SET CHARACTER SET utf8");

				}catch(PDOException $e){

					die($e->getMessage());

				}
			}

			return self::$cont;
		}
		public static function disconnect(){

			self::$cont=null;
		}
	}
?>
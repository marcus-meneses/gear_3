<?php

#[AllowDynamicProperties]
class App 
{ 
	
	private $name;
	
	private $controller;
	private $action;
	public  $Data = [];
	
	private $benchMarkMethod;
	private $startTime;
	private $endTime;
	
	function __construct( $applicationName )
	{
		global $autoload;
		global $config;

		$this->startTime = microtime( TRUE );	
		$this->name = $applicationName;
		$this->benchMarkMethod = $config['benchmarkMethod'];

		$this->loadExceptionService();
		$this->loadHooksService();
		
		for ( $i = 0; $i < count( $autoload['plugins'] ); $i++ ) {
			$this->loadPlugin( $autoload['plugins'][$i]);
		}

		if ( $config['authorization'] == true) {
			$this->loadAuthorizationService();
		}

		if ( $config['logActive'] == true) {
			$this->loadLogService();
		}

		$this->afterConstruct();

		if ( isset( $this->hooksService ) ) {
			$this->hooksService->trigger( 'app.boot', $this );
		}
	}

	function __destruct()
	{
		$this->afterDestruct();
		$this->endTime = microtime( TRUE );
		
		if( $this->benchMarkMethod != 'none' ) {
			if ( $this->benchMarkMethod == 'alert') {
				echo '<script> alert("' . ( ( $this->endTime - $this->startTime ) ) . ' seconds elapsed");</script>';
				return 0;
			}
			else if ( $this->benchMarkMethod == 'echo' ) {
				echo "Execution time : " . ( ( $this->endTime - $this->startTime ) );
				return 0;
			}
			else if ( $this->benchMarkMethod == 'silent' ) {
				echo "<!-- " . ( ( $this->endTime - $this->startTime ) ) . " seconds -->";
				return 0;
			}
			else {
				return ( ( $this->endTime - $this->startTime ) );
			}
		}	
	}
	
	public static function create( $applicationName ) 
	{
		return new static( $applicationName );
	}
	
	private function afterConstruct()
	{
		
	}
	
	private function afterDestruct()
	{	
		if ( isset( $this->hooksService ) ) {
			$this->hooksService->trigger( 'app.shutdown', $this );
		}

		if ( ob_get_level() > 0 ) {
			ob_end_flush();
		}
	}
	
	private function parseUrlData() 
	{	
		
		global $config;
		global $authorization;
			
		$scriptDir = rtrim( dirname( $_SERVER["SCRIPT_NAME"] ?? '' ), '/' );
		$requestPath = parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) ?? '/';
		$uri = '/' . trim( str_replace( $scriptDir, '', $requestPath ), '/' );
		$uri = urldecode( $uri );
		
		$urlData = explode( "/", ltrim( $uri, "/" ) );

		$defaddr = explode ("/", $config['defaultRoute']);
		$defaults['controller']=$defaddr[0];
		$defaults['action']=$defaddr[1];

		
		if ( isset( $urlData[0]) && ( $urlData[0] != '' ) ) {
			if ( isset( $urlData[1] ) && $urlData[1] != '' ){
				if ( isset( $urlData[2] ) ){
					for ( $i = 2; $i < count( $urlData ); $i++ ){
						$this->Data['URI'][$i-2] = $urlData[$i];
					}
				}
				else {
					$this->Data['URI'] = [];
				}
				$this->action = $urlData[1];
			}
			else {
				$this->action = $defaults['action'];
				$this->Data['URI'] = [];
			}

			$this->controller = $urlData[0];
		}
		else {
			$this->controller = $defaults['controller'];
			$this->action = $defaults['action'];
			$this->Data['URI'] = [];
		}

		$this->Data['REQUEST']=$_REQUEST;
		$this->Data['GET']=$_GET;
		$this->Data['POST']=$_POST;
		$this->Data['COOKIE']=$_COOKIE;
		$this->Data['FILES']=$_FILES;
		$this->Data['METHOD']=$_SERVER['REQUEST_METHOD'] ?? 'GET';
	 

		if ( $config['authorization'] == true ) {
			 	if ( $this->authorizationService->isUserAuthorized( $this->controller, $this->action ) == true ) {
				if ( $config['logActive'] == true ) {
					$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
					$this->logService->logData('Access to controller |'.$this->controller.'| method |'.$this->action.'| by IP '.$clientIp);
				}

			 		return true;
				} else {
					
					 if($config['authorizationHandle']=='exception') 
					 {
						$this->exceptionsService->raise( 'accessUnauthorized' );
						return false;		 
					} else  if($config['authorizationHandle']=='redirect')
					{

					  //log unauthorized redirect here

					  if ( $config['logActive'] == true) 	$this->logService->logData('Redirected to '.HTTP_ADDRESS.$config['defaultRoute'].' due to wrong credentials accessing controller |'.$this->controller.'| action |'.$this->action.'|');

					//change this to defaultRoute in config file!
					   $this->rRedirect(HTTP_ADDRESS.$config['defaultRoute']);
					} else 
					{

						$this->exceptionsService->raise( 'authorizationUndefined' );
						return false;

					}
				}
		}

		return true;

	} // end of parseUrlData() method


	public function run(){
		if ($this->parseUrlData()==true) {
			$this->execute();
		} else {
			//couldn't run (exception thrown, etc, but could not run).
		}
	}

	public function root($complimentary)
	{
		echo HTTP_ADDRESS.$complimentary;
	}

	public function execute()
	{
		function ob_html_compress( $buf )
		{
			return $buf;
			/*
			return preg_replace( 
				array( '/<!--(.*)-->/Uis', 
				"/[[:blank:]]+/"), 
				array( '', ' '), 
				str_replace( array( "\n", "\r", "\t" ),
				'', 
				$buf 
			) );
			*/
		}
		
		ob_start( "ob_html_compress" );
		
		if ( $this->controller == '' ){
			$this->exceptionsService->raise( 'controllerNotFound' );
			exit;
		}
			
		if ( $this->action == '' ){
			$this->exceptionsService->raise( 'actionNotFound' );
			exit;
		}
				
		if ( !preg_match( '/^[a-zA-Z0-9_]+$/', $this->controller ) ) {
			$this->exceptionsService->raise( 'controllerNameInvalid' );
			exit;
		}
			
		if ( !preg_match( '/^[a-zA-Z0-9_]+$/', $this->action ) ) {
			$this->exceptionsService->raise( 'actionNameInvalid' );
			exit;
		}
			
		$this->loadController( $this->controller, $this, $this->Data );
	
		if ( !method_exists( $this->{$this->controller.'Controller'}, $this->action ) ) {
			$this->exceptionsService->raise( 'actionNotFound' );
			exit;
		}
		else {
			if ( isset( $this->hooksService ) ) {
				$this->hooksService->trigger( 'app.before_dispatch', $this->controller, $this->action, $this->Data );
			}

			$this->{$this->controller.'Controller'}->{$this->action}( $this->Data );

			if ( isset( $this->hooksService ) ) {
				$this->hooksService->trigger( 'app.after_dispatch', $this->controller, $this->action, $this->Data );
			}
		}
		
	} // end of execute() method
	
	private function loadController( $controllerName, $parentApp, $dat )
	{
		$controllerClassName = ucfirst( $controllerName );
		$fileForInclusion = MODULES . $controllerName.'/controller.php';

		if ( file_exists( $fileForInclusion ) ){
			require_once( $fileForInclusion );
			$this->{$controllerName.'Controller'} = $controllerClassName::create( $controllerName, $parentApp, $dat );

			////print_r($this->{$controllerName.'Controller'});
		}
		else {
			$this->exceptionsService->raise( 'controllerNotFound' );
			exit;
		}
		
	}
	
	private function loadExceptionService()
	{
		$serviceName = 'exceptions';
		$serviceClassName = ucfirst( $serviceName );
		$fileForInclusion = SERVICES . '' . $serviceName . '.php';
	
		if ( file_exists( $fileForInclusion ) ) {
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $serviceName, $this );
		}
		else {
			//$this->primitiveException->raise( 'serviceNotFound' );
			//cannot throw exception via our method
			try {
				throw new Exception("Exceptions Service not found", 1);
			} catch(Exception $r) {
				echo $r->getMessage();
			}
			
			
			
		}
	}

	private function loadHooksService()
	{
		$serviceName = 'hooks';
		$serviceClassName = ucfirst( $serviceName );
		$fileForInclusion = SERVICES . '' . $serviceName . '.php';
	
		if ( file_exists( $fileForInclusion ) ) {
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $serviceName, $this );
		}
		else {
			//$this->primitiveException->raise( 'serviceNotFound' );
			//cannot throw exception via our method
			try {
				throw new Exception("Hooks Service not found", 1);
			} catch(Exception $r) {
				echo $r->getMessage();
			}
			
			
			
		}
	}

	public function base_url($locationdata){
		$completeLocation = HTTP_ADDRESS.$locationdata;
		return $completeLocation;
	}

	public function theme_url($locationdata){
		$completeLocation = THEMES.$locationdata;
		return $completeLocation;
	}


	


	private function loadLogService()
	{
		$serviceName = 'log';
		$serviceClassName = ucfirst( $serviceName );
		$fileForInclusion = SERVICES . '' . $serviceName . '.php';
	
		if ( file_exists( $fileForInclusion ) ) 
		{
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $serviceName, $this );
		}
		else 
		{
			$this->exceptionsService->raise( 'serviceNotFound' );
		}
	}


	private function loadAuthorizationService()
	{
		$serviceName = 'authorization';
		$serviceClassName = ucfirst( $serviceName );
		$fileForInclusion = SERVICES . '' . $serviceName . '.php';
		
		if ( file_exists( $fileForInclusion ) ) {
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $serviceName, $this );
		}
		else {
			$this->exceptionsService->raise( 'serviceNotFound' );
		}
	}

	private function loadPlugin( $pluginName )
	{
		$pluginClassName = ucfirst( $pluginName );
		$fileForInclusion = PLUGINS . '' . $pluginName . '/' . $pluginName . '.php';
		
		if ( file_exists( $fileForInclusion ) ){
			include_once( $fileForInclusion );
			$this->{$pluginName.'Plugin'} = $pluginClassName::create( $pluginName );
		}
		else {
			$this->exceptionsService->raise( 'pluginNotFound' );
		}	
	}

	public function getController()
	{
		return $this->controller;
	}
	
	public  function getAction()
	{
		return $this->action;
	}
		
	public function getData()
	{
		return $this->Data;
	}
	
	public function greet()
	{
		echo "Application <b>" . $this->name . "</b> Online <br/>";
	}

	public function redirect( $destination ) 
	{
		header( "Location: " . $destination );
		exit;
	}	


	public function rRedirect( $destination ) 
	{
		header( "Location: " . $destination, true, 302 );
		exit;
	}	


	
}

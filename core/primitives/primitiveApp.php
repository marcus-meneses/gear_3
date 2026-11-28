<?php

#[AllowDynamicProperties]
class App 
{ 
	
	private $name;
	
	private $controller;
	private $action;
	public  $Data = [];
	
	function __construct( ?string $applicationName = null )
	{
		$this->loadConfigService();

		$template = $this->configService->get( 'template', 'pretty' );
		if ( !defined( 'THEMES' ) ) {
			define( 'THEMES', HTTP_ADDRESS . 'public/themes/' . $template . '/' );
		}
		if ( !defined( 'BACKENDTHEMES' ) ) {
			define( 'BACKENDTHEMES', ABSOLUTE_PATH . 'public/themes/' . $template . '/' );
		}

		$this->name = $applicationName ?? $this->configService->get( 'appname', 'Gear App' );

		$this->loadExceptionService();
		$this->loadHooksService();
		
		foreach ( $this->configService->getAutoload( 'plugins' ) as $pluginName ) {
			$this->loadPlugin( $pluginName );
		}

		if ( $this->configService->get( 'authorization' ) == true ) {
			$this->loadAuthorizationService();
		}

		if ( $this->configService->get( 'logActive' ) == true ) {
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
	}
	
	public static function create( ?string $applicationName = null ) 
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
		$scriptDir = rtrim( dirname( $_SERVER["SCRIPT_NAME"] ?? '' ), '/' );
		$requestPath = parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) ?? '/';
		$uri = '/' . trim( str_replace( $scriptDir, '', $requestPath ), '/' );
		$uri = urldecode( $uri );
		
		$urlData = explode( "/", ltrim( $uri, "/" ) );

		$defaultRoute = $this->configService->get( 'defaultRoute', 'home/index' );
		$defaddr = explode( "/", $defaultRoute );
		$defaults['controller'] = $defaddr[0];
		$defaults['action'] = $defaddr[1];

		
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
	 

		if ( $this->configService->get( 'authorization' ) == true ) {
			 	if ( $this->authorizationService->isUserAuthorized( $this->controller, $this->action ) == true ) {
				if ( $this->configService->get( 'logActive' ) == true ) {
					$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
					$this->logService->logData('Access to controller |'.$this->controller.'| method |'.$this->action.'| by IP '.$clientIp);
				}

			 		return true;
				} else {
					$authHandle = $this->configService->get( 'authorizationHandle', 'exception' );
					 if($authHandle == 'exception') 
					 {
						$this->exceptionsService->raise( 'accessUnauthorized' );
						return false;		 
					} else  if($authHandle == 'redirect')
					{
					  if ( $this->configService->get( 'logActive' ) == true ) 	$this->logService->logData('Redirected to '.HTTP_ADDRESS.$defaultRoute.' due to wrong credentials accessing controller |'.$this->controller.'| action |'.$this->action.'|');

					   $this->rRedirect(HTTP_ADDRESS.$defaultRoute);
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
	
	private function loadConfigService()
	{
		$serviceName = 'config';
		$serviceClassName = ucfirst( $serviceName );
		$fileForInclusion = Service::resolveFile( $serviceName, true );

		if ( $fileForInclusion !== null ) {
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $serviceName, $this );
		}
		else {
			throw new RuntimeException("Config Service not found");
		}
	}

	private function loadExceptionService()
	{
		$serviceName = 'exceptions';
		$serviceClassName = ucfirst( $serviceName );
		$fileForInclusion = Service::resolveFile( $serviceName, true );
	
		if ( $fileForInclusion !== null ) {
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $serviceName, $this );
		}
		else {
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
		$fileForInclusion = Service::resolveFile( $serviceName, true );
	
		if ( $fileForInclusion !== null ) {
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $serviceName, $this );
		}
		else {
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
		$fileForInclusion = Service::resolveFile( $serviceName, true );
	
		if ( $fileForInclusion !== null ) 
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
		$fileForInclusion = Service::resolveFile( $serviceName, true );
		
		if ( $fileForInclusion !== null ) {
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

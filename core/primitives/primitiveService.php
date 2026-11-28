<?php

#[AllowDynamicProperties]
abstract class Service 
{	
	protected $name;

	public $App;
	
	function __construct( $serviceName, &$parentApp )
	{
		$this->name = $serviceName;

		$this->App = &$parentApp;


		$this->afterConstruct();
	}

	function __destruct()
	{	
		$this->afterDestruct();
	}

	public static function create( $serviceName, $parentApp ) 
	{
		return new static( $serviceName, $parentApp );
	}

	public function greet()
	{
		echo "Service <b>" . $this->name . "</b> Online <br/>";
	}

	public static function resolveFile( string $serviceName, bool $coreOnly = false ): ?string
	{
		if ( !$coreOnly ) {
			$appFile = SERVICES . $serviceName . '.php';
			if ( file_exists( $appFile ) ) {
				return $appFile;
			}
		}

		$coreFile = CORE_SERVICES . $serviceName . '.php';
		if ( file_exists( $coreFile ) ) {
			return $coreFile;
		}

		return null;
	}

	protected function loadCoreService( $serviceName )
	{
		$serviceClassName = ucfirst( $serviceName );
		$fileForInclusion = self::resolveFile( $serviceName, true );

		if ( $fileForInclusion !== null ) {
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $this->name . '.' . $serviceName, $this->App );
		}
		else {
			if ( $this->App && isset( $this->App->exceptionsService ) ) {
				$this->App->exceptionsService->raise( 'serviceNotFound' );
			}
		}
	}

	protected function loadService( $serviceName )
	{
		$serviceClassName = ucfirst( $serviceName );
		$fileForInclusion = self::resolveFile( $serviceName, false );
		
		if ( $fileForInclusion !== null ) {
			include_once( $fileForInclusion );
			$this->{$serviceName.'Service'} = $serviceClassName::create( $this->name . '.' .$serviceName, $this->App );
		}
		else {
			if ( $this->App && isset( $this->App->exceptionsService ) ) {
				$this->App->exceptionsService->raise( 'serviceNotFound' );
			}
		}
	}
	
	abstract protected function afterConstruct();

	abstract protected function afterDestruct();
	
}

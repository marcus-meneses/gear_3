<?php

class Exceptions extends Service 
{
	public function raise( $exceptionName ) 
	{
		$logActive = $this->App->configService->get( 'logActive', false );

		try {
			$exceptionName = $exceptionName . 'Exception';
			$exceptionClassName = ucfirst( $exceptionName );
			require_once( EXCEPTIONS . $exceptionName . '.php' );

			if ( $logActive == true && isset( $this->App->logService ) ) {
				$this->App->logService->logData( 'Exception |' . $exceptionName . '| raised by the system.' );
			}

			throw new $exceptionClassName();
		} catch ( Exception $err ) {
			if ( method_exists( $err, 'handle' ) ) {
				$err->handle( $this->App->configService );
			}

			if ( $logActive == true && isset( $this->App->logService ) ) {
				$this->App->logService->logData( 'Exception |' . $err->getMess() . '| successfully caught.' );
			}
		}	
	}

	protected function afterDestruct()
	{
	}

	protected function afterConstruct()
	{
	}
}

<?php

class PrimitiveException extends Exception
{
	function __construct() 
	{
		$this->message = "Default PrimitiveException Message";
	}

	public function getMess()
	{
		return $this->message;
	}

	public function handle( ?Config $configService = null )
	{ 
		$notify = $configService ? $configService->get( 'exceptionNotify', false ) : false;
		$method = $configService ? $configService->get( 'exceptionNotifyMethod', 'silent' ) : 'silent';

		if ( $notify == true ) {
			if ( $method == 'silent' ) {
				echo "<!-- " . $this->message . " -->";
			}
			else if ( $method == 'echo' ) {
				echo $this->message;
			}
			else if ( $method == 'alert' ) {
				echo '<script> alert("' . $this->message . '");</script>';
			} 
			else if ( $method == 'trace' ) {
				echo $this->message;
				debug_print_backtrace();
			} 
			else {
				echo "<!-- " . $this->message . " -->";
			}
		}	
	}
}

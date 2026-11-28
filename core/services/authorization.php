<?php

class Authorization extends Service
{
	protected function afterConstruct() 
	{
		$this->loadCoreService( 'sessions' );
	}


	protected function afterDestruct() 
	{
	 
	}


    public function setUserCredentials( $userid, $class ) 
	{
        $this->sessionsService->set( 'session_user', $userid );
        $this->sessionsService->set( 'session_class', $class );
    }

    public function unsetUserCredentials() 
	{
        $this->sessionsService->remove( 'session_user' );
        $this->sessionsService->remove( 'session_class' );
    }

    public function getUserClass()
	{
        return $this->sessionsService->get( 'session_class' );
    }

	public function getSessionID()
	{
        return $this->sessionsService->id();
    }

    public function getUserId()
	{
        return $this->sessionsService->get( 'session_user' );
    }

    public function isUserAuthenticated()
	{
        return isset( $_SESSION['session_class'] ); 
    }

    public function isUserAuthorized( $controller, $action )
	{
     	$routes = $this->App->configService->getRoutes();
     	$userClass = $this->getUserClass();

		if ( isset( $routes['any'][$controller][$action] ) ) return true;

		if ( $userClass == false ) return false;

		if ( isset( $routes[$userClass][$controller][$action] ) ) return true;
	
		return false;   	
    }
}
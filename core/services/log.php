<?php

class Log extends Service
{

 

	protected function afterConstruct()
	{
		$this->loadCoreService('files');
	}


	protected function afterDestruct() 
	{
	 
	}

	 
	public function greet()
	{
		echo "Log service <b>" . $this->name . "</b> Online <br/>";
	}


    public function logData($data)
    {
        $logMode = $this->App->configService->get('logMode', 'single');
 
        if ($logMode == 'single') {
            $this->filesService->KR_log('gear.log', $data );
        } else if ($logMode == 'daily') {
            //open today's file and print to it;
        }
    }
	
    
}
<?php
namespace OCA\OCCWeb\Controller;

use Exception;
use OC;
use OC\Console\Application;
use OCP\IRequest;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\AppFramework\Http\DataResponse;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\OutputInterface;
use Psr\Log\LoggerInterface;

class OccController extends Controller
{
    private $logger;
    private $userId;
    private $application;
    private $symphonyApplication;
    private $output;

    public function __construct($AppName, IRequest $request, $userId)
    {
        parent::__construct($AppName, $request);
        $this->logger = OC::$server->get(LoggerInterface::class);
        $this->userId = $userId;
        
        $this->application = OC::$server->get(Application::class);
        $this->output = new OccOutput(OutputInterface::VERBOSITY_NORMAL, true);
        $this->application->loadCommands(new StringInput(""), $this->output);
        
        $reflectionProperty = new \ReflectionProperty(Application::class, 'application');
        $reflectionProperty->setAccessible(true);
        $this->symphonyApplication = $reflectionProperty->getValue($this->application);
        $this->symphonyApplication->setAutoExit(false);
    }

    #[NoCSRFRequired]
    public function index()
    {
        return new TemplateResponse('occweb_v2', 'index');
    }

    private function run($input)
    {
        try {
            $this->symphonyApplication->run($input, $this->output);
            return $this->output->fetch();
        } catch (\Throwable $ex) {
            $this->logger->error($ex->getMessage(), ['exception' => $ex]);
            return "error: " . $ex->getMessage();
        }
    }

    public function cmd($command = '')
    {
        $this->logger->debug("OCC Command: " . $command);
        
        $command = trim($command);
        if (strpos($command, 'occ ') === 0) {
            $command = substr($command, 4);
        } elseif ($command === 'occ') {
            $command = 'list';
        }
        
        $input = new StringInput($command);
        $response = $this->run($input);
        
        return new DataResponse($response);
    }

    public function list() {
        $defs = $this->symphonyApplication->all();
        $cmds = array();
        foreach ($defs as $d) {
            $cmds[] = $d->getName();
        }
        return new DataResponse($cmds);
    }
}
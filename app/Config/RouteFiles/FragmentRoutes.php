<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/fragment', 'Fragment::index');
$routes->get('/fragment/pc', 'Fragment::pagePC');
$routes->get('/fragment/pc/new', 'Fragment::pagePCNew');
$routes->get('/fragment/pc/api/get-by-site/(:num)', 'Fragment::apiPCGetBySite/$1');
$routes->post('/fragment/pc/api/create', 'Fragment::apiPCCreate');
$routes->get('/fragment/pc/api/(:num)', 'Fragment::apiPCRead/$1');
$routes->get('/fragment/pc/(:num)', 'Fragment::pagePCRead/$1');
$routes->post('/fragment/pc/update', 'Fragment::postPCUpdate');
$routes->get('/fragment/pc/delete/(:num)', 'Fragment::getPCDelete/$1');
$routes->post('/fragment/pc/img/create', 'Fragment::postPCImgCreate');
$routes->post('/fragment/pc/img/delete', 'Fragment::postPCImgDelete');
$routes->get('/fragment/pc/change-site/(:num)', 'Fragment::pagePCChangeSite/$1');
$routes->post('/fragment/pc/change-site/submit', 'Fragment::postPCChangeSiteSubmit');
$routes->get('/fragment/pc/change-user/(:num)', 'Fragment::pagePCChangeUser/$1');
$routes->post('/fragment/pc/change-user/submit', 'Fragment::postPCChangeUserSubmit');

$routes->get('/fragment/monitor', 'Fragment::pageMonitor');
$routes->get('/fragment/monitor/(:num)', 'Fragment::pageMonitorRead/$1');
$routes->get('/fragment/monitor/new', 'Fragment::pageMonitorNew');
$routes->post('/fragment/monitor/create', 'Fragment::postMonitorCreate');
$routes->get('/fragment/monitor/edit/(:num)', 'Fragment::pageMonitorEdit/$1');
$routes->post('/fragment/monitor/update', 'Fragment::postMonitorUpdate');
$routes->post('/fragment/monitor/delete', 'Fragment::postMonitorDelete');
$routes->post('/fragment/monitor/api/create', 'Fragment::apiMonitorCreate');
$routes->get('/fragment/monitor/api/get-by-site/(:num)', 'Fragment::apiMonitorGetBySite/$1');
$routes->get('/fragment/monitor/change-site/(:num)', 'Fragment::pageMonitorChangeSite/$1');
$routes->post('/fragment/monitor/change-site/submit', 'Fragment::postMonitorChangeSiteSubmit');
$routes->get('/fragment/monitor/change-host/(:num)', 'Fragment::pageMonitorChangeHost/$1');
$routes->post('/fragment/monitor/change-host/submit', 'Fragment::postMonitorChangeHostSubmit');

$routes->get('/fragment/printer', 'Fragment::pagePrinter');
$routes->get('/fragment/printer/new', 'Fragment::pagePrinterNew');
$routes->get('/fragment/printer/api/get-by-site/(:num)', 'Fragment::apiPrinterGetBySite/$1');
$routes->post('/fragment/printer/api/create', 'Fragment::apiPrinterCreate');
$routes->get('/fragment/printer/(:num)', 'Fragment::pagePrinterRead/$1');
$routes->post('/fragment/printer/update', 'Fragment::postPrinterUpdate');
$routes->get('/fragment/printer/delete/(:num)', 'Fragment::getPrinterDelete/$1');
$routes->post('/fragment/printer/img/create', 'Fragment::postPrinterImgCreate');
$routes->post('/fragment/printer/img/delete', 'Fragment::postPrinterImgDelete');
$routes->get('/fragment/printer/change-site/(:num)', 'Fragment::pagePrinterChangeSite/$1');
$routes->post('/fragment/printer/change-site/submit', 'Fragment::postPrinterChangeSiteSubmit');
$routes->get('/fragment/printer/change-host/(:num)', 'Fragment::pagePrinterChangeHost/$1');
$routes->post('/fragment/printer/change-host/submit', 'Fragment::postPrinterChangeHostSubmit');

$routes->get('/fragment/site', 'Fragment::pageSite');
$routes->get('/fragment/site/(:num)', 'Fragment::pageSiteRead/$1');
$routes->get('/fragment/site/new', 'Fragment::pageSiteNew');
$routes->post('/fragment/site/create', 'Fragment::postSiteCreate');
$routes->get('/fragment/site/edit/(:num)', 'Fragment::pageSiteEdit/$1');
$routes->post('/fragment/site/update', 'Fragment::postSiteUpdate');
$routes->post('/fragment/site/delete', 'Fragment::postSiteDelete');
$routes->get('/fragment/site/api/get-sites', 'Fragment::apiSiteGet');

$routes->get('/fragment/staff', 'Fragment::pageStaff');
$routes->get('/fragment/staff/(:num)', 'Fragment::pageStaffRead/$1');
$routes->get('/fragment/staff/new', 'Fragment::pageStaffNew');
$routes->post('/fragment/staff/create', 'Fragment::postStaffCreate');
$routes->get('/fragment/staff/edit/(:num)', 'Fragment::pageStaffEdit/$1');
$routes->post('/fragment/staff/update', 'Fragment::postStaffUpdate');
$routes->post('/fragment/staff/delete', 'Fragment::postStaffDelete');
$routes->get('/fragment/staff/api/get-by-site/(:num)', 'Fragment::apiStaffGetBySite/$1');

$routes->get('/fragment/designation', 'Fragment::pageDesignation');
//$routes->get('/fragment/designation/(:num)', 'Fragment::pageDesignationRead/$1');
//$routes->get('/fragment/designation/new', 'Fragment::pageDesignationNew');
$routes->post('/fragment/designation/create', 'Fragment::postDesignationCreate');
//$routes->get('/fragment/designation/edit/(:num)', 'Fragment::pageDesignationEdit/$1');
$routes->post('/fragment/designation/update', 'Fragment::postDesignationUpdate');
$routes->post('/fragment/designation/delete', 'Fragment::postDesignationDelete');

$routes->get('/fragment/department', 'Fragment::pageDepartment');
$routes->post('/fragment/department/create', 'Fragment::postDepartmentCreate');
$routes->post('/fragment/department/update', 'Fragment::postDepartmentUpdate');
$routes->post('/fragment/department/delete', 'Fragment::postDepartmentDelete');

$routes->get('/fragment/layout', 'FragmentLayout::index');
$routes->get('/fragment/layout/new', 'FragmentLayout::pageLayoutNew');
$routes->post('/fragment/layout/create', 'FragmentLayout::postLayoutCreate');
$routes->get('/fragment/layout/(:num)', 'FragmentLayout::pageLayoutRead/$1');
$routes->get('/fragment/layout/delete/(:num)', 'FragmentLayout::pageLayoutDelete/$1');
$routes->post('/fragment/layout/update', 'FragmentLayout::postLayoutUpdate/$1'); // only for updating detail
$routes->get('/fragment/layout/(:num)/floor', 'FragmentLayout::pageLayoutFloor/$1');
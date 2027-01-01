<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$route['default_controller'] = "login";
$route['404_override'] = 'login/error';


/*********** USER DEFINED ROUTES *******************/

$route['loginMe'] = 'login/loginMe';
$route['dashboard'] = 'user';
$route['logout'] = 'user/logout';

/*********** ADMIN CONTROLLER ROUTES *******************/
$route['noaccess'] = 'login/noaccess';
$route['userListing'] = 'admin/userListing';
$route['userListing/(:num)'] = "admin/userListing/$1";
$route['addNew'] = "admin/addNew";
$route['addNewUser'] = "admin/addNewUser";
$route['editOld'] = "admin/editOld";
$route['editOld/(:num)'] = "admin/editOld/$1";
$route['editUser'] = "admin/editUser";
$route['deleteUser'] = "admin/deleteUser";
$route['log-history'] = "admin/logHistory";
$route['log-history-backup'] = "admin/logHistoryBackup";
$route['log-history/(:num)'] = "admin/logHistorysingle/$1";
$route['log-history/(:num)/(:num)'] = "admin/logHistorysingle/$1/$2";
$route['backupLogTable'] = "admin/backupLogTable";
$route['backupLogTableDelete'] = "admin/backupLogTableDelete";
$route['log-history-upload'] = "admin/logHistoryUpload";
$route['logHistoryUploadFile'] = "admin/logHistoryUploadFile";

/*********** MANAGER CONTROLLER ROUTES *******************/
$route['tasks'] = "manager/tasks";
$route['addNewTask'] = "manager/addNewTask";
$route['addNewTasks'] = "manager/addNewTasks";
$route['editOldTask/(:num)'] = "manager/editOldTask/$1";
$route['editTask'] = "manager/editTask";
$route['deleteTask/(:num)'] = "manager/deleteTask/$1";

/*********** USER CONTROLLER ROUTES *******************/
$route['loadChangePass'] = "user/loadChangePass";
$route['changePassword'] = "user/changePassword";
$route['pageNotFound'] = "user/pageNotFound";
$route['checkEmailExists'] = "user/checkEmailExists";
$route['endTask/(:num)'] = "user/endTask/$1";
$route['etasks'] = "user/etasks";
$route['userEdit'] = "user/loadUserEdit";
$route['updateUser'] = "user/updateUser";


/*********** LOGIN CONTROLLER ROUTES *******************/
$route['forgotPassword'] = "login/forgotPassword";
$route['resetPasswordUser'] = "login/resetPasswordUser";
$route['resetPasswordConfirmUser'] = "login/resetPasswordConfirmUser";
$route['resetPasswordConfirmUser/(:any)'] = "login/resetPasswordConfirmUser/$1";
$route['resetPasswordConfirmUser/(:any)/(:any)'] = "login/resetPasswordConfirmUser/$1/$2";
$route['createPasswordUser'] = "login/createPasswordUser";


/*********** COMPANY MASTER ROUTES *******************/
$route['companymaster'] = "admin/companymaster";
$route['updateCompanyInfo'] = "admin/updateCompanyInfo";

/*********** BASIC MASTER ROUTES *******************/
$route['suppliermaster'] = "admin/suppliermaster";
$route['fetchSupplier'] = "admin/fetchSupplier";
$route['addnewSupplier'] = "admin/addnewSupplier";
$route['updateSupplier/(:any)'] = "admin/updateSupplier/$1";
$route['deleteSupplier'] = "admin/deleteSupplier";
$route['rowmaterialmaster'] = "admin/rowmaterialmaster";
$route['fetchRowmaterial'] = "admin/fetchRowmaterial";
$route['addnewmaterialdata'] = "admin/addnewmaterialdata";
$route['updateRawmaterial/(:any)'] = "admin/updateRawmaterial/$1";
$route['deleteRawmaterial'] = "admin/deleteRawmaterial";
$route['vendormaster'] = "admin/vendormaster";
$route['fetchVendor'] = "admin/fetchVendor";
$route['addnewVendor'] = "admin/addnewVendor";
$route['updateVendor/(:any)'] = "admin/updateVendor/$1";
$route['deleteVendor'] = "admin/deleteVendor";
$route['uspmaster'] = "admin/uspmaster";
$route['fetchUSP'] = "admin/fetchUSP";
$route['addnewUSP'] = "admin/addnewUSP";
$route['updateUSP/(:any)'] = "admin/updateUSP/$1";
$route['deleteUSP'] = "admin/deleteUSP";
$route['finishedgoodsmaster'] = "admin/finishedgoodsmaster";
$route['fetchfinishedgoods'] = "admin/fetchfinishedgoods";
$route['addnewFinishedgoods'] = "admin/addnewFinishedgoods";
$route['updateFinishedgoods/(:any)'] = "admin/updateFinishedgoods/$1";
$route['deletefinishedgoods'] = "admin/deletefinishedgoods";
$route['plattingmaster'] = "admin/plattingmaster";
$route['fetchplattinglist'] = "admin/fetchplattinglist";
$route['addnewPlatting'] = "admin/addnewPlatting";
$route['updatePlattingmaster/(:any)'] = "admin/updatePlattingmaster/$1";
$route['deleteplatting'] = "admin/deleteplatting";
$route['rejectionmaster'] = "admin/rejectionmaster";
$route['fetchrRjectionglist'] = "admin/fetchrRjectionglist";
$route['addnewRejection'] = "admin/addnewRejection";
$route['updateRejectionmaster/(:any)'] = "admin/updateRejectionmaster/$1";
$route['deleteRejection'] = "admin/deleteRejection";
$route['buyermaster'] = "admin/buyermaster";
$route['fetchrBuyerlist'] = "admin/fetchrBuyerlist";
$route['addnewBuyer'] = "admin/addnewBuyer";
$route['updateBuyer/(:any)'] = "admin/updateBuyer/$1";
$route['deleteBuyer'] = "admin/deleteBuyer";
$route['buyerpo'] = "admin/buyerpo";
$route['addnewBuyerpo'] = "admin/addnewBuyerpo";
$route['checkBuyerpoandbuyeralredayexists'] = "admin/checkBuyerpoandbuyeralredayexists";
$route['fetchrBuyerpolist'] = "admin/fetchrBuyerpolist";
$route['deleteBuyerpo'] = "admin/deleteBuyerpo";
$route['supplierpo'] = "admin/supplierpo";
$route['addnewSupplierpo'] = "admin/addnewSupplierpo";
$route['fetchSupplierpolist'] = "admin/fetchSupplierpolist";
$route['deleteSupplierpo'] = "admin/deleteSupplierpo";
$route['addbuyeritem'] = "admin/addbuyeritem";
$route['deleteBuyerpoitem'] = "admin/deleteBuyerpoitem";
$route['getBuyerCurrency'] = "admin/getBuyerCurrency";
$route['viewBuyerpo/(:any)'] = "admin/viewBuyerpo/$1";
$route['getPartnumberByid'] = "admin/getPartnumberByid";
$route['addSuplieritem'] = "admin/addSuplieritem";
$route['viewSupplierpo/(:any)'] = "admin/viewSupplierpo/$1";
$route['deleteSupplierpoitem'] = "admin/deleteSupplierpoitem";
$route['getBuyerPonumberbyBuyerid'] = "admin/getBuyerPonumberbyBuyerid";
$route['getBuyerPonumberbyBuyeridvendorpo'] = "admin/getBuyerPonumberbyBuyeridvendorpo";
$route['getBuyerPonumberbyBuyeridforsupplierandvendorpo'] = "admin/getBuyerPonumberbyBuyeridforsupplierandvendorpo";
$route['getSuppliritemonlyforgetbuyeritemonly'] = "admin/getSuppliritemonlyforgetbuyeritemonly";
$route['getSuppliritemonlyforgetbuyeritemonlyfrompo'] = "admin/getSuppliritemonlyforgetbuyeritemonlyfrompo";
$route['getBuyerItemsforDisplay'] = "admin/getBuyerItemsforDisplay";
$route['getBuyerItemsforDisplayBybuyerid'] = "admin/getBuyerItemsforDisplayBybuyerid";
$route['vendorpo'] = "admin/vendorpo";
$route['fetchVendorpolist'] = "admin/fetchVendorpolist";
$route['addnewVendorpo'] = "admin/addnewVendorpo";
$route['getfinishedgoodsPartnumberByid'] = "admin/getfinishedgoodsPartnumberByid";
$route['addVendoritem'] = "admin/addVendoritem";
$route['deleteVendorpo'] = "admin/deleteVendorpo";
$route['deleteVendorpoitem'] = "admin/deleteVendorpoitem";
$route['viewVendorpo/(:any)'] = "admin/viewVendorpo/$1";
$route['viewVendorpo'] = "admin/viewVendorpo";
$route['getSuppliritemonly'] = "admin/getSuppliritemonly";
$route['supplierpoconfirmation'] = "admin/supplierpoconfirmation";
$route['addSupplierpoconfirmation'] = "admin/addSupplierpoconfirmation";
$route['fetchSupplierpoconfirmationlist'] = "admin/fetchSupplierpoconfirmationlist";
$route['getSupplierPonumberbySupplierid'] = "admin/getSupplierPonumberbySupplierid";
$route['editSupplierpoconfirmation/(:any)'] = "admin/editSupplierpoconfirmation/$1";
$route['getSupplierItemsforDisplay'] = "admin/getSupplierItemsforDisplay";
$route['deleteSupplierPoconfirmation'] = "admin/deleteSupplierPoconfirmation";
$route['getRowmaterialPartnumberByid'] = "admin/getRowmaterialPartnumberByid";
$route['getRowmaterialPartnumberByidsupplierpoconfirmation'] = "admin/getRowmaterialPartnumberByidsupplierpoconfirmation";
$route['getSuppliergoodsPartnumberByidvendorpoconfirmation'] = "admin/getSuppliergoodsPartnumberByidvendorpoconfirmation";
$route['addSupplierpoConfirmationitem'] = "admin/addSupplierpoConfirmationitem";
$route['getfinishedgoodsPartnumberByidvendor'] = "admin/getfinishedgoodsPartnumberByidvendor";
$route['getVendorDetailsBysupplierponumber'] = "admin/getVendorDetailsBysupplierponumber";
$route['getBuyerDetailsBysupplierponumberforbuyer'] = "admin/getBuyerDetailsBysupplierponumberforbuyer";
$route['getBuyerDetailsBysupplierponumberforbuyerpo'] = "admin/getBuyerDetailsBysupplierponumberforbuyerpo";
$route['getbuyerpoidforshowinitems'] = "admin/getbuyerpoidforshowinitems";
$route['deleteSupplierpoconfirmationitem'] = "admin/deleteSupplierpoconfirmationitem";
$route['viewSupplierpoconfirmation/(:any)'] = "admin/viewSupplierpoconfirmation/$1";
$route['getSupplirbuyernamesupplierpo'] = "admin/getSupplirbuyernamesupplierpo";
$route['getBuyerDetailsBysupplierponumber'] = "admin/getBuyerDetailsBysupplierponumber";
$route['vendorpoconfirmation'] = "admin/vendorpoconfirmation";
$route['addVendorpoconfirmation'] = "admin/addVendorpoconfirmation";
$route['fetchVendorrpoconfirmationlist'] = "admin/fetchVendorrpoconfirmationlist";
$route['getVendorPonumberbySupplierid'] = "admin/getVendorPonumberbySupplierid";
$route['getBuyerNamebySupplierid'] = "admin/getBuyerNamebySupplierid";
$route['addvendorpoconfirmation'] = "admin/addvendorpoconfirmation";
$route['getVendoritemonly'] = "admin/getVendoritemonly";
$route['getSuppliergoodsPartnumberByid'] = "admin/getSuppliergoodsPartnumberByid";
$route['saveVendorconfromationpoitem'] = "admin/saveVendorconfromationpoitem";
$route['deleteVendorpoconfirmatuionitem'] = "admin/deleteVendorpoconfirmatuionitem";
$route['deleteVendorPoconfirmation'] = "admin/deleteVendorPoconfirmation";
$route['jobWork'] = "admin/jobWork";
$route['addjobwork'] = "admin/addjobwork";
$route['fetchJobworklist'] = "admin/fetchJobworklist";
$route['getSuppliernamebyvendorpo'] = "admin/getSuppliernamebyvendorpo";
$route['getSuppliergoodsPartnumberByidjobwork'] = "admin/getSuppliergoodsPartnumberByidjobwork";
$route['saveJobworktem'] = "admin/saveJobworktem";
$route['deleteJobwork'] = "admin/deleteJobwork";
$route['editBuyerpo/(:any)'] = "admin/editBuyerpo/$1";
$route['editSupplierpo/(:any)'] = "admin/editSupplierpo/$1";
$route['editVendorpo/(:any)'] = "admin/editVendorpo/$1";
$route['deleteVendorpoitemedit'] = "admin/deleteVendorpoitemedit";
$route['billofmaterial'] = "admin/billofmaterial";
$route['fetchBillofmaterial'] = "admin/fetchBillofmaterial";
$route['addnewBillofmaterial'] = "admin/addnewBillofmaterial";
$route['saveBillofmaterialtem'] = "admin/saveBillofmaterialtem";
$route['deleteBillofmaterial'] = "admin/deleteBillofmaterial";
$route['vendorbillofmaterial'] = "admin/vendorbillofmaterial";
$route['fetchvendorBillofmaterial'] = "admin/fetchvendorBillofmaterial";
$route['addvendorBillofmaterial'] = "admin/addvendorBillofmaterial";
$route['deletevendorBillofmaterial'] = "admin/deletevendorBillofmaterial";
$route['getBuyerItemsforDisplaybyvendorpo'] = "admin/getBuyerItemsforDisplaybyvendorpo";
$route['getbuyerdetialsbybuyerponumber'] = "admin/getbuyerdetialsbybuyerponumber";
$route['getVendoritemsonlyvendorBillofmaterial'] = "admin/getVendoritemsonlyvendorBillofmaterial";
$route['getSuppliergoodsPartnumberByidforvendorbillofmaetrial'] = "admin/getSuppliergoodsPartnumberByidforvendorbillofmaetrial";
$route['saveVendorbilloamaterialitems'] = "admin/saveVendorbilloamaterialitems";
$route['deleteVendorbillofmaterialpoitem'] = "admin/deleteVendorbillofmaterialpoitem";
$route['viewVendorbillofmaterial/(:any)'] = "admin/viewVendorbillofmaterial/$1";
$route['getVendorDetailsBybuyerPOnumber'] = "admin/getVendorDetailsBybuyerPOnumber";
$route['getSupplierdetailsbyvendorponumber'] = "admin/getSupplierdetailsbyvendorponumber";
$route['getItemdetailsdependonvendorpobom'] = "admin/getItemdetailsdependonvendorpobom";
$route['packinginstaruction'] = "admin/packinginstaruction";
$route['addnewpackinginstruction'] = "admin/addnewpackinginstruction";
$route['fetchpackinginstartion'] = "admin/fetchpackinginstartion";
$route['addnewPackinginstruction'] = "admin/addnewPackinginstruction";
$route['deletepackinginstraction'] = "admin/deletepackinginstraction";
$route['addpackinginstractiondetails/(:any)'] = "admin/addpackinginstractiondetails/$1";
$route['editpackinginstraction/(:any)'] = "admin/editpackinginstraction/$1";
$route['updatepackinginstraction'] = "admin/updatepackinginstraction";
$route['addpackinginstractiondetailsaction'] = "admin/addpackinginstractiondetailsaction";
$route['deletepackinginstractionsubitem'] = "admin/deletepackinginstractionsubitem";
$route['getBuyerpoitemonly'] = "admin/getBuyerpoitemonly";
$route['exportdetails'] = "admin/exportdetails";
$route['fetchexportdetails'] = "admin/fetchexportdetails";
$route['addnewExportDetails'] = "admin/addnewExportDetails";
$route['editexportdetails/(:any)'] = "admin/editexportdetails/$1";
$route['updatexportdetails'] = "admin/updatexportdetails";
$route['deleteexportdetailsmain'] = "admin/deleteexportdetailsmain";
$route['addExportdetailsitems/(:any)'] = "admin/addExportdetailsitems/$1";
$route['getbuyeramdpackgindetails'] = "admin/getbuyeramdpackgindetails";
$route['challanform'] = "admin/challanform";
$route['packagingform'] = "admin/packagingform";
$route['rrchallan'] = "admin/rrchallan";
$route['incomingdetails'] = "admin/incomingdetails";
$route['getVendorpoitems'] = "admin/getVendorpoitems";
$route['getVendorPonumberbyVendorid'] = "admin/getVendorPonumberbyVendorid";
$route['addnewencomingdetails'] = "admin/addnewencomingdetails";
$route['fetchincomingdeatils'] = "admin/fetchincomingdeatils";
$route['editincomingdetails/(:any)'] = "admin/editincomingdetails/$1";
$route['viewincomingdetails/(:any)'] = "admin/viewincomingdetails/$1";
$route['deleteIncomingDetails'] = "admin/deleteIncomingDetails";
$route['saveincomingitem'] = "admin/saveincomingitem";
$route['deleteIncomingDetailsitem'] = "admin/deleteIncomingDetailsitem";
$route['getVendorsItemsforDisplay'] = "admin/getVendorsItemsforDisplay";
$route['getincomingListforDisplay'] = "admin/getincomingListforDisplay";
$route['viewexportdetails/(:any)'] = "admin/viewexportdetails/$1";
$route['editjobwork/(:any)'] = "admin/editjobwork/$1";
$route['scrapreturn'] = "admin/scrapreturn";
$route['addnewScrapreturn'] = "admin/addnewScrapreturn";
$route['fetchscrapreturn'] = "admin/fetchscrapreturn";
$route['deletescrapreturn'] = "admin/deletescrapreturn";
$route['savescrapreturnitem'] = "admin/savescrapreturnitem";
$route['deletescrapreturnitem'] = "admin/deletescrapreturnitem";
$route['editscrapreturn/(:any)'] = "admin/editscrapreturn/$1";
$route['currentorderstatus'] = "admin/currentorderstatus";
$route['reworkrejectionreturn'] = "admin/reworkrejectionreturn";
$route['addneworkrejection'] = "admin/addneworkrejection";
$route['fetchreworkrejection'] = "admin/fetchreworkrejection";
$route['deletereworkrejection'] = "admin/deletereworkrejection";
$route['editreworkrejection/(:any)'] = "admin/editreworkrejection/$1";
$route['getbuyerpodetailsforvendorbillofmaterial'] = "admin/getbuyerpodetailsforvendorbillofmaterial";
$route['getBuyerDetailsByvendorpoautofill'] = "admin/getBuyerDetailsByvendorpoautofill";
$route['getIncomingDetailsofbillofmaterial'] = "admin/getIncomingDetailsofbillofmaterial";
$route['getSuppliergoodsreworkrejectionvendor'] = "admin/getSuppliergoodsreworkrejectionvendor";
$route['getSuppliergoodsreworkrejectionsupplier'] = "admin/getSuppliergoodsreworkrejectionsupplier";
$route['savereworkrejectiontem'] = "admin/savereworkrejectiontem";
$route['deleteReworkRejectionitem'] = "admin/deleteReworkRejectionitem";
$route['addchallanform'] = "admin/addchallanform";
$route['fetchchallanform'] = "admin/fetchchallanform";
$route['deletechallanform'] = "admin/deletechallanform";
$route['editchallanform/(:any)'] = "admin/editchallanform/$1";
$route['saveChallanformitem'] = "admin/saveChallanformitem";
$route['deleteChallanformitem'] = "admin/deleteChallanformitem";
$route['debitnote'] = "admin/debitnote";
$route['addnewdebitnote'] = "admin/addnewdebitnote";
$route['fetchdebitnotedetails'] = "admin/fetchdebitnotedetails";
$route['editdebitnoteform/(:any)'] = "admin/editdebitnoteform/$1";
$route['deletedebitnote'] = "admin/deletedebitnote";
$route['saveDebitnoteitem'] = "admin/saveDebitnoteitem";
$route['deleteDebitnoteitem'] = "admin/deleteDebitnoteitem";
$route['paymentdetails'] = "admin/paymentdetails";
$route['addnewpaymentdetails'] = "admin/addnewpaymentdetails";
$route['fetchPaymentdetails'] = "admin/fetchPaymentdetails";
$route['deletepaymentdetails'] = "admin/deletepaymentdetails";
$route['editpaymentdetails/(:any)'] = "admin/editpaymentdetails/$1";
$route['addpaymentdetailsdata/(:any)'] = "admin/addpaymentdetailsdata/$1";
$route['get_vendorpodata'] = "admin/get_vendorpodata";
$route['get_supplierpodata'] = "admin/get_supplierpodata";
$route['poddetails'] = "admin/poddetails";
$route['fetchpoddetails'] = "admin/fetchpoddetails";
$route['addNewPODdetails'] = "admin/addNewPODdetails";
$route['savepoditem'] = "admin/savepoditem";
$route['deletepoddetails'] = "admin/deletepoddetails";
$route['deletePODitem'] = "admin/deletePODitem";
$route['addpaymentdetailsdata/(:any)'] = "admin/addpaymentdetailsdata/$1";
$route['get_vendorpodata_with_debit_data'] = "admin/get_vendorpodata_with_debit_data";
$route['get_supplierpodata_debit_data'] = "admin/get_supplierpodata_debit_data";
$route['qualityrecord'] = "admin/qualityrecord";
$route['addNewqualityrecord'] = "admin/addNewqualityrecord";
$route['fetchqulityrecords'] = "admin/fetchqulityrecords";
$route['savequlityrecorditem'] = "admin/savequlityrecorditem";
$route['stockform'] = "admin/stockform";
$route['getbuyerpodetailsforvendorstockform'] = "admin/getbuyerpodetailsforvendorstockform";
$route['getItemdetailsdependonvendorpoforstockform'] = "admin/getItemdetailsdependonvendorpoforstockform";
$route['addNewstockform'] = "admin/addNewstockform";
$route['fetchstockformrecords'] = "admin/fetchstockformrecords";
$route['saveStockformitem'] = "admin/saveStockformitem";
$route['deleteStockformitem'] = "admin/deleteStockformitem";
$route['deletestockform'] = "admin/deletestockform";
$route['editstcokformdetails/(:any)'] = "admin/editstcokformdetails/$1";
$route['viewstcokformdetails/(:any)'] = "admin/viewstcokformdetails/$1";
$route['getincominglotnumberbyvendor'] = "admin/getincominglotnumberbyvendor";
$route['getinvoiceqtybyLotnumber'] = "admin/getinvoiceqtybyLotnumber";
$route['fetchexportrecordsitem'] = "admin/fetchexportrecordsitem";
$route['fetchrejecteditem/(:any)'] = "admin/fetchrejecteditem/$1";
$route['omschallan'] = "admin/omschallan";
$route['fetchomschallan'] = "admin/fetchomschallan";
$route['addNewOMSChallan'] = "admin/addNewOMSChallan";
$route['deleteomschallan'] = "admin/deleteomschallan";
$route['saveomschallanitem'] = "admin/saveomschallanitem";
$route['deleteOmschallnitem'] = "admin/deleteOmschallnitem";
$route['editomschallan/(:any)'] = "admin/editomschallan/$1";
$route['enquiryform'] = "admin/enquiryform";
$route['fetchenquiryform'] = "admin/fetchenquiryform";
$route['addnewenquiryform'] = "admin/addnewenquiryform";
$route['saveenquiryformitem'] = "admin/saveenquiryformitem";
$route['editeqnuiryformdatabyid/(:any)'] = "admin/editeqnuiryformdatabyid/$1";
$route['editvendorpoconfirmation/(:any)'] = "admin/editvendorpoconfirmation/$1";
$route['deleteBillofmaterialitem'] = "admin/deleteBillofmaterialitem";
$route['checkvendorpoandvendornumber'] = "admin/checkvendorpoandvendornumber";
$route['checkvendorpoandvendornumberinbillofmaterial'] = "admin/checkvendorpoandvendornumberinbillofmaterial";
$route['checkvendorpoandvendornumberinvendorbillofmaterial'] = "admin/checkvendorpoandvendornumberinvendorbillofmaterial";
$route['fetchincomingdeatilsitemlistadd/(:any)'] = "admin/fetchincomingdeatilsitemlistadd/$1";
$route['editbillofmaterial/(:any)'] = "admin/editbillofmaterial/$1";
$route['editvendorbillofmaterial/(:any)'] = "admin/editvendorbillofmaterial/$1";
$route['stockrejectionform'] = "admin/stockrejectionform";
$route['fetchenstockrejectionform'] = "admin/fetchenstockrejectionform";
$route['addnewrejectionform'] = "admin/addnewrejectionform";
$route['editrejetionform/(:any)'] = "admin/editrejetionform/$1";
$route['deleterejectionform'] = "admin/deleterejectionform";
$route['addrejectionformitemsdata/(:any)'] = "admin/addrejectionformitemsdata/$1";
$route['fetchenstockrejectionformitemdata/(:any)'] = "admin/fetchenstockrejectionformitemdata/$1";
$route['fetchenstockrejectionformitemdata/(:any)'] = "admin/fetchenstockrejectionformitemdata/$1";
$route['addrejectionformitemsdatamultientries'] = "admin/addrejectionformitemsdatamultientries";
$route['saverejectedformitemdata'] = "admin/saverejectedformitemdata";
$route['viewrejectionformitemdetails'] = "admin/viewrejectionformitemdetails";
$route['fetch_stock_rejection_form_ttem_details'] = "admin/fetch_stock_rejection_form_ttem_details";
$route['deleterejectionformitem'] = "admin/deleterejectionformitem";
$route['getStockdatadependsonvendorpo'] = "admin/getStockdatadependsonvendorpo";
$route['getbuyerorderqtyfrompartnumber'] = "admin/getbuyerorderqtyfrompartnumber";
$route['vendorponumberforviewitemstockform_display'] = "admin/vendorponumberforviewitemstockform_display";
$route['getallcalculationrejecteditems'] = "admin/getallcalculationrejecteditems";
$route['deletequlityrecords'] = "admin/deletequlityrecords";
$route['deletequalityrecordsitem'] = "admin/deletequalityrecordsitem";
$route['editqulityrecordform/(:any)'] = "admin/editqulityrecordform/$1";
$route['getallcalculationexportitems'] = "admin/getallcalculationexportitems";
$route['getallbalencecalculationexportitems'] = "admin/getallbalencecalculationexportitems";
$route['deletejobworkitem'] = "admin/deletejobworkitem";
$route['editpoddetails/(:any)'] = "admin/editpoddetails/$1";
$route['getexportdetailsforqulityrecord'] = "admin/getexportdetailsforqulityrecord";
$route['deleteenquiryformdata'] = "admin/deleteenquiryformdata";
$route['deleteenquiryformitemdata'] = "admin/deleteenquiryformitemdata";
$route['geteditenquiryformitemdata'] = "admin/geteditenquiryformitemdata";
$route['getVendorPoconfirmationvendorlist'] = "admin/getVendorPoconfirmationvendorlist";
$route['downlaodsupplierpo/(:any)'] = "admin/downlaodsupplierpo/$1";
$route['downloadvendorpo/(:any)'] = "admin/downloadvendorpo/$1";
$route['downloadvendorpowithoutsupplier/(:any)'] = "admin/downloadvendorpowithoutsupplier/$1";
$route['downloadreworkrejection/(:any)'] = "admin/downloadreworkrejection/$1";
$route['downloadpackinginstraction/(:any)'] = "admin/downloadpackinginstraction/$1";
$route['downloadreworkrejectionvendor/(:any)'] = "admin/downloadreworkrejectionvendor/$1";
$route['downloadchallanform/(:any)'] = "admin/downloadchallanform/$1";
$route['downloadchallanformvendor/(:any)'] = "admin/downloadchallanformvendor/$1";
$route['downlaoddebitnote/(:any)'] = "admin/downlaoddebitnote/$1";
$route['downlaoddebitnotevendor/(:any)'] = "admin/downlaoddebitnotevendor/$1";
$route['downlaodjobworkchllan/(:any)'] = "admin/downlaodjobworkchllan/$1";
$route['getdownloadscrapreturn/(:any)'] = "admin/downloadscrapreturn/$1";
$route['downloadomsblasting/(:any)'] = "admin/downloadomsblasting/$1";
$route['downloadomsmachinary/(:any)'] = "admin/downloadomsmachinary/$1";
$route['downloadcomplainform/(:any)'] = "admin/downloadcomplainform/$1";
$route['downloadpreexportform/(:any)'] = "admin/downloadpreexportform/$1";
$route['downloadenquiryformdata/(:any)'] = "admin/downloadenquiryformdata/$1";
$route['scrapcalculationreport'] = "admin/scrapcalculationreport";
$route['downlaod_scrap_calculation_report'] = "admin/downlaod_scrap_calculation_report";
$route['productionstatusreport'] = "admin/productionstatusreport";
$route['downlaod_production_status_report'] = "admin/downlaod_production_status_report";
$route['getpreviousaddednotesfordisplay']  = "admin/getpreviousaddednotesfordisplay";
$route['savebillofmaterialnotes']  = "admin/savebillofmaterialnotes";
$route['getbuyerdetailsbybuteridoritemid'] = "admin/getbuyerdetailsbybuteridoritemid";
$route['getbuyeritemdataforitemedit'] = "admin/getbuyeritemdataforitemedit";
$route['getSupplieritemdataforitemedit'] = "admin/getSupplieritemdataforitemedit";
$route['getVendoritemdataforitemedit'] = "admin/getVendoritemdataforitemedit";
$route['getSupplierpoconfimationitemedit'] = "admin/getSupplierpoconfimationitemedit";
$route['getvendorpoconfirmationitemedit'] = "admin/getvendorpoconfirmationitemedit";
$route['getIncomingDetailitemedit'] = "admin/getIncomingDetailitemedit";
$route['geteditBillofmaterialitem'] = "admin/geteditBillofmaterialitem";
$route['geteditVendorbillofmaterialpoitem'] = "admin/geteditVendorbillofmaterialpoitem";
$route['geteditDebitnoteitemedit'] = "admin/geteditDebitnoteitemedit";
$route['geteditjobworkitem'] = "admin/geteditjobworkitem";
$route['geteditReworkRejectionitem'] = "admin/geteditReworkRejectionitem";
$route['geteditqualityrecordsitem'] = "admin/geteditqualityrecordsitem";
$route['geteditrejectionformitem'] = "admin/geteditrejectionformitem";
$route['geteditpackinginstractionsubitem'] = "admin/geteditpackinginstractionsubitem";
$route['geteditStockformitem'] = "admin/geteditStockformitem";
$route['editrejectedformitemdata'] = "admin/editrejectedformitemdata";
$route['geteditChallanformitem'] = "admin/geteditChallanformitem";
$route['geteditScrpareturnid'] = "admin/geteditScrpareturnid";
$route['geteditPODitem'] = "admin/geteditPODitem";
$route['getVendoritemonlyforpod'] = "admin/getVendoritemonlyforpod";
$route['getSuppliergoodsreworkrejectionvendorpod'] = "admin/getSuppliergoodsreworkrejectionvendorpod";
$route['geteditChallanformitemforedititem'] = "admin/geteditChallanformitemforedititem";
$route['getVendorPonumberbySupplieridvendorbillofmaterial'] = "admin/getVendorPonumberbySupplieridvendorbillofmaterial";
$route['getVendoritemonlyforchallan'] = "admin/getVendoritemonlyforchallan";
$route['getdebitnotepartnumberdetails_byvendor'] = "admin/getdebitnotepartnumberdetails_byvendor";
$route['getSuppliergoodsreworkrejectionvendorchallan'] = "admin/getSuppliergoodsreworkrejectionvendorchallan";
$route['getSuppliergoodsreworkrejectionvendorreworkrejection'] = "admin/getSuppliergoodsreworkrejectionvendorreworkrejection";
$route['getVendoritemonlyforreworkrejection'] = "admin/getVendoritemonlyforreworkrejection";
$route['getpreviousshortexcess'] = "admin/getpreviousshortexcess";
$route['getSupplierPonumberbySupplieridvendorponew'] = "admin/getSupplierPonumberbySupplieridvendorponew";
$route['buyerpodetailsreport'] = "admin/buyerpodetailsreport";
$route['complaintform'] = "admin/complaintform";
$route['addcomplaintform'] = "admin/addcomplaintform";
$route['fetchcompalintrecords'] = "admin/fetchcompalintrecords";
$route['deletecomplainform'] = "admin/deletecomplainform";
$route['editcomplainform/(:any)'] = "admin/editcomplainform/$1";
$route['itcreport'] = "admin/itcreport";
$route['getPartDetailsbypartnumber'] = "admin/getPartDetailsbypartnumber";
$route['addcreditnote'] = "admin/addcreditnote";
$route['getBuyerPonumbercreditnote'] = "admin/getBuyerPonumbercreditnote";
$route['getPartnumberBypartnumberforcreitnote'] = "admin/getPartnumberBypartnumberforcreitnote";
$route['getexportInvoicebybyerpo'] = "admin/getexportInvoicebybyerpo";
$route['getInvoicedateforcreditdate'] = "admin/getInvoicedateforcreditdate";
$route['fetchcreditnoterecords'] = "admin/fetchcreditnoterecords";
$route['creditnote'] = "admin/creditnote";
$route['saveCreditnoteitem'] = "admin/saveCreditnoteitem";
$route['deletecreditnote'] = "admin/deletecreditnote";
$route['deletecreditnoteitem'] = "admin/deletecreditnoteitem";
$route['editcreditnote/(:any)'] = "admin/editcreditnote/$1";
$route['getbuyeritemonly'] = "admin/getbuyeritemonly";
$route['checkvendorpoandvendornumberinvendorpoconfirmation'] = "admin/checkvendorpoandvendornumberinvendorpoconfirmation";
$route['checkvendorpoandvendornumberinsupplierpoconfirmation'] = "admin/checkvendorpoandvendornumberinsupplierpoconfirmation";
$route['geteditcreditnoteitem'] = "admin/geteditcreditnoteitem";
$route['checkvendorpoandvendornumberinpoddetails'] = "admin/checkvendorpoandvendornumberinpoddetails";
$route['checksupplierandvendornumberinpoddetails'] = "admin/checksupplierandvendornumberinpoddetails";
$route['preexport'] = "admin/preexport";
$route['fetchpreexportdetails'] = "admin/fetchpreexportdetails";
$route['addnewfreexport'] = "admin/addnewfreexport";
$route['deletepreexport'] = "admin/deletepreexport";
$route['editpreexport/(:any)'] = "admin/editpreexport/$1";
$route['exportdetailsitemdetails/(:any)'] = "admin/exportdetailsitemdetails/$1";
$route['fetchpreexportitemdetails/(:any)'] = "admin/fetchpreexportitemdetails/$1";
$route['addpreexportitemdetails/(:any)'] = "admin/addpreexportitemdetails/$1";
$route['get_preexport_item_details'] = "admin/get_preexport_item_details";
$route['deletepreexportitemdetails'] = "admin/deletepreexportitemdetails";
$route['editaddpreexportitemdetails/(:any)'] = "admin/editaddpreexportitemdetails/$1";
$route['addexportitemdetailswithattributes/(:any)'] = "admin/addexportitemdetailswithattributes/$1";
$route['fetchpreexportitemdetailsattribute/(:any)'] = "admin/fetchpreexportitemdetailsattribute/$1";
$route['addexportitemdetailswithattributesvalues/(:any)'] = "admin/addexportitemdetailswithattributesvalues/$1";
$route['deletepreexportitemattributes'] = "admin/deletepreexportitemattributes";
$route['editexportitemdetailswithattributesvalues/(:any)'] = "admin/editexportitemdetailswithattributesvalues/$1";
$route['chamaster'] = "admin/chamaster";
$route['fetchCHA'] = "admin/fetchCHA";
$route['addnewCha'] = "admin/addnewCha";
$route['updatecha/(:any)'] = "admin/updatecha/$1";
$route['deletecha'] = "admin/deletecha";
$route['salestrackingreport'] = "admin/salestrackingreport";
$route['fetchsalestrackingReport'] = "admin/fetchsalestrackingReport";
$route['addsalestrackingreport'] = "admin/addsalestrackingreport";
$route['getinvoicedetilsbyinvoiceid'] = "admin/getinvoicedetilsbyinvoiceid";
$route['deletesalestracking'] = "admin/deletesalestracking";
$route['getcreditnotedetailsbycreditnoteid'] = "admin/getcreditnotedetailsbycreditnoteid";
$route['getdebitnotedetailsbydebitenoteeid'] = "admin/getdebitnotedetailsbydebitenoteeid";
$route['getnumberofcartoonsfrompreexport'] = "admin/getnumberofcartoonsfrompreexport";
$route['editsalestrackingreport/(:any)'] = "admin/editsalestrackingreport/$1";
$route['checkifpartnumberisalreadyexists'] = "admin/checkifpartnumberisalreadyexists";
$route['checkifpackingintractionalreadyexists'] = "admin/checkifpackingintractionalreadyexists";
$route['fetchproductionstatusreport'] = "admin/fetchproductionstatusreport";
$route['chadebitnote'] = "admin/chadebitnote";
$route['addchadebitnote'] = "admin/addchadebitnote";
$route['fetchadebitnote'] = "admin/fetchadebitnote";
$route['supplierporeport'] = "admin/supplierporeport";
$route['fetchsupplierporeport'] = "admin/fetchsupplierporeport";
$route['deletechadebitnote'] = "admin/deletechadebitnote";
$route['editchadebitnote/(:any)'] = "admin/editchadebitnote/$1";
$route['salestrackingexcelreport'] = "admin/salestrackingexcelreport";
$route['paymentdetailsreport'] = "admin/paymentdetailsreport";
$route['downlaodchadebitnote/(:any)'] = "admin/downlaodchadebitnote/$1";
$route['uspincoming'] = "admin/uspincoming";
$route['addnewuspincoming'] = "admin/addnewuspincoming";
$route['customercompliant'] = "admin/customercompliant";
$route['addnewcustomercomplaint'] = "admin/addnewcustomercomplaint";
$route['getBuyerPonumberbyBuyeridforcoustomercomplint'] = "admin/getBuyerPonumberbyBuyeridforcoustomercomplint";
$route['getpartsusingbuyerpo'] = "admin/getpartsusingbuyerpo";
$route['getpartdescriptionusingpartnumber'] = "admin/getpartdescriptionusingpartnumber";
$route['fetchcustomercompalintreport'] = "admin/fetchcustomercompalintreport";
$route['editcustomercomplaint/(:any)'] = "admin/editcustomercomplaint/$1";
$route['deletecustomercompalintreport'] = "admin/deletecustomercompalintreport";
$route['fetchproductionstatusreport'] = "admin/fetchproductionstatusreport";
$route['suppliervendorcompliant'] = "admin/suppliervendorcompliant";
$route['searchstockreport'] = "admin/searchstockreport";
$route['fetchserchstocksrport'] = "admin/fetchserchstocksrport";
$route['searchstock/(:any)'] = "admin/searchstock/$1";
$route['fetchsearchstockrecords/(:any)'] = "admin/fetchsearchstockrecords/$1";
$route['getalltotalcalculationstockform/(:any)'] = "admin/getalltotalcalculationstockform/$1";
$route['downlaodcustomercomplaint/(:any)'] = "admin/downlaodcustomercomplaint/$1";
$route['fetchsuppliervendorrport'] = "admin/fetchsuppliervendorrport";
$route['addnewsuppliervendorcomplaint'] = "admin/addnewsuppliervendorcomplaint";
$route['deletesuppliervendorcompalintreport'] = "admin/deletesuppliervendorcompalintreport";
$route['editsuppliervendorcompalint/(:any)'] = "admin/editsuppliervendorcompalint/$1";
$route['printstock/(:any)'] = "admin/printstock/$1";
$route['downlaodsuppliervendorcomplaint/(:any)'] = "admin/downlaodsuppliervendorcomplaint/$1";
$route['viewpackinginstraction/(:any)'] = "admin/viewpackinginstraction/$1";
$route['viewchadebitnote/(:any)'] = "admin/viewchadebitnote/$1";
$route['viewsalestrackingreport/(:any)'] = "admin/viewsalestrackingreport/$1";
$route['viewvendorpoconfirmation/(:any)'] = "admin/viewvendorpoconfirmation/$1";
$route['viewbillofmaterial/(:any)'] = "admin/viewbillofmaterial/$1";
$route['viewVendorbillofmaterial/(:any)'] = "admin/viewVendorbillofmaterial/$1";
$route['viewjobwork/(:any)'] = "admin/viewjobwork/$1";
$route['viewreworkrejection/(:any)'] = "admin/viewreworkrejection/$1";
$route['viewchallanform/(:any)'] = "admin/viewchallanform/$1";
$route['viewscrapreturn/(:any)'] = "admin/viewscrapreturn/$1";
$route['viewomschallan/(:any)'] = "admin/viewomschallan/$1";
$route['vieweqnuiryformdatabyid/(:any)'] = "admin/vieweqnuiryformdatabyid/$1";
$route['viewdebitnoteform/(:any)'] = "admin/viewdebitnoteform/$1";
$route['viewcreditnoteform/(:any)'] = "admin/viewcreditnoteform/$1";
$route['viewpaymentdetails/(:any)'] = "admin/viewpaymentdetails/$1";
$route['viewpoddetails/(:any)'] = "admin/viewpoddetails/$1";
$route['viewqulityrecordform/(:any)'] = "admin/viewqulityrecordform/$1";
$route['viewcustomercomplaint/(:any)'] = "admin/viewcustomercomplaint/$1";
$route['viewsuppliervendorcompalint/(:any)'] = "admin/viewsuppliervendorcompalint/$1";
$route['getChallanPObychaid'] = "admin/getChallanPObychaid";
$route['getuspdate'] = "admin/getuspdate";
$route['deleteuspincoming'] = "admin/deleteuspincoming";
$route['edituspincomig/(:any)'] = "admin/edituspincomig/$1";
$route['viewuspincomig/(:any)'] = "admin/viewuspincomig/$1";
$route['deleteuspincomingitem'] = "admin/deleteuspincomingitem";
$route['addscraprejection'] = "admin/addscraprejection";
$route['deleteuspincomingitem'] = "admin/deleteuspincomingitem";
$route['samplingmaster'] = "admin/samplingmaster";
$route['fetchSamplingmaster'] = "admin/fetchSamplingmaster";
$route['addnewSamplingmaster'] = "admin/addnewSamplingmaster";
$route['deletesampling'] = "admin/deletesampling";
$route['updatesampling/(:any)'] = "admin/updatesampling/$1";
$route['addsamplingmethod/(:any)'] = "admin/addsamplingmethod/$1";
$route['fetchsamplingmethodtrans/(:any)'] = "admin/fetchsamplingmethodtrans/$1";
$route['addnewSamplingmethod/(:any)'] = "admin/addnewSamplingmethod/$1";
$route['deletesamplingmethod'] = "admin/deletesamplingmethod";
$route['updatesamplingmethodtrans/(:any)'] = "admin/updatesamplingmethodtrans/$1";
$route['qcchallan'] = "admin/qcchallan";
$route['fetchqcchallan'] = "admin/fetchqcchallan";
$route['addqcchallan'] = "admin/addqcchallan";
$route['saveQcchallanitem'] = "admin/saveQcchallanitem";
$route['deleteQcchllanitem'] = "admin/deleteQcchllanitem";
$route['deleteqcchllan'] = "admin/deleteqcchllan";
$route['editqcchallan/(:any)'] = "admin/editqcchallan/$1";
$route['viewqcchallan/(:any)'] = "admin/viewqcchallan/$1";
$route['getqcchallanitemdata'] = "admin/getqcchallanitemdata";
$route['downlaodqcchallan/(:any)'] = "admin/downlaodqcchallan/$1";
$route['teammaster'] = "admin/teammaster";
$route['fetchteammaster'] = "admin/fetchteammaster";
$route['addteam'] = "admin/addteam";
$route['deleteteammaster'] = "admin/deleteteammaster";
$route['updateteammaster/(:any)'] = "admin/updateteammaster/$1";
$route['addteammembers/(:any)'] = "admin/addteammembers/$1";
$route['fetchteammemberlist/(:any)'] = "admin/fetchteammemberlist/$1";
$route['addteammemberaction/(:any)'] = "admin/addteammemberaction/$1";
$route['deleteteammember'] = "admin/deleteteammember";
$route['updateteammember/(:any)'] = "admin/updateteammember/$1";
$route['savescraprejectiondetails'] = "admin/savescraprejectiondetails";
$route['cbam'] = "admin/cbam";
$route['hourly_inspection_report'] = "admin/hourly_inspection_report";
$route['emailpaymentdetails'] = "admin/emailpaymentdetails";
$route['fetchthrlyreportlist'] = "admin/fetchthrlyreportlist";
$route['updatehourlyworkingreportdata/(:any)'] = "admin/updatehourlyworkingreportdata/$1";
$route['downloadgetepasssup/(:any)'] = "admin/downloadgetepasssup/$1";
$route['downloadgetepassvendor/(:any)'] = "admin/downloadgetepassvendor/$1";
$route['updatehrlyinspectionreport'] = "admin/updatehrlyinspectionreport";
$route['saveAssignitem'] = "admin/saveAssignitem";
$route['update_data_hrly_sampling_record'] = "admin/update_data_hrly_sampling_record";
$route['scraptype'] = "admin/scraptype";
$route['fetchscraptypelist'] = "admin/fetchscraptypelist";
$route['addnewscraptype'] = "admin/addnewscraptype";
$route['editscraptype/(:any)'] = "admin/editscraptype/$1";
$route['scrap_invoice'] = "admin/scrap_invoice";
$route['fetchscrapinvoice'] = "admin/fetchscrapinvoice";
$route['addnewscrapinvoice'] = "admin/addnewscrapinvoice";
$route['savescrapinvoiceitem'] = "admin/savescrapinvoiceitem";
$route['gethsncodefromscraptype'] = "admin/gethsncodefromscraptype";
$route['deletescrapinvoicedata'] = "admin/deletescrapinvoicedata";
$route['deleteScrapinvoiceitem'] = "admin/deleteScrapinvoiceitem";
$route['editscrapinvoice/(:any)'] = "admin/editscrapinvoice/$1";
$route['getscrapinvoiceitemdata'] = "admin/getscrapinvoiceitemdata";
$route['downloadscrapinvoic/(:any)'] = "admin/downloadscrapinvoic/$1";
$route['downloaddirectstock/(:any)'] = "admin/downloaddirectstock/$1";
$route['checkifbuyerpoisexitsinsupplierpo'] = "admin/checkifbuyerpoisexitsinsupplierpo";
$route['checkifbuyerpoisexitsinvendorpo'] = "admin/checkifbuyerpoisexitsinvendorpo";
$route['checkifsupplierisexitsinvendorpo'] = "admin/checkifsupplierisexitsinvendorpo";
$route['checkifsupplieridisinsupplierpoconfirm'] = "admin/checkifsupplieridisinsupplierpoconfirm";
$route['fetchUser'] = "admin/fetchUser";
$route['packingmaster'] = "admin/packingmaster";
$route['addnewpackingmaster'] = "admin/addnewpackingmaster";
$route['fetchpackingmaster'] = "admin/fetchpackingmaster";
$route['deletepackingmasterdata'] = "admin/deletepackingmasterdata";
$route['editpackingmaster/(:any)'] = "admin/editpackingmaster/$1";
$route['packing_challan'] = "admin/packing_challan";
$route['addnewpackingchallan'] = "admin/addnewpackingchallan";
$route['fetchpackingchallan'] = "admin/fetchpackingchallan";
$route['savepackingchallanitem'] = "admin/savepackingchallanitem";
$route['deletepackinchallandata'] = "admin/deletepackinchallandata";
$route['deletepackingchallanitem'] = "admin/deletepackingchallanitem";
$route['editpackingchallan/(:any)'] = "admin/editpackingchallan/$1";
$route['getpackingchallanitamdata'] = "admin/getpackingchallanitamdata";
$route['export_history_report'] = "admin/export_history_report";
$route['fetchexporthistoryreport'] = "admin/fetchexporthistoryreport";
$route['downlaodpackingchallandata/(:any)'] = "admin/downlaodpackingchallandata/$1";
$route['checkvendorpoisenggwithvendorpoconfirmation'] = "admin/checkvendorpoisenggwithvendorpoconfirmation";
$route['export_inspection_report'] = "admin/export_inspection_report_dwnload";
$route['getcurrentlivestock'] = "admin/getcurrentlivestock";
$route['checkvendorpoisassigninVBM'] = "admin/checkvendorpoisassigninVBM";
$route['checkvendorpoisassigninBM'] = "admin/checkvendorpoisassigninBM";
$route['downlaodcreditnote/(:any)'] = "admin/downlaodcreditnote/$1";
$route['vendor_rejection_form'] = "admin/vendor_rejection_form";
$route['tdir'] = "admin/tdir";
$route['addTDIR'] = "admin/addTDIR";
$route['fetchtdirreport'] = "admin/fetchtdirreport";
$route['incoming_lots/(:any)'] = "admin/incoming_lots/$1";
$route['deletetdirreport'] = "admin/deletetdirreport";
$route['edit_tdir/(:any)'] = "admin/edit_tdir/$1";
$route['getvendorpartdetialstdir_report'] = "admin/getvendorpartdetialstdir_report";
$route['getbuyerdetialsbyvendorponumberfortdir'] = "admin/getbuyerdetialsbyvendorponumberfortdir";
$route['tdir_attachment/(:any)'] = "admin/tdir_attachment/$1";
$route['deletetdirattachment'] = "admin/deletetdirattachment";
$route['instrument'] = "admin/instrument";
$route['fetchtintrument'] = "admin/fetchtintrument";
$route['angadia_report'] = "admin/angadia_report";
$route['reworkrecordform'] = "admin/reworkrecordform";
$route['addreworkrecord'] = "admin/addreworkrecord";
$route['fetchreworkrecordlist'] = "admin/fetchreworkrecordlist";
$route['deletereworkrecordreport'] = "admin/deletereworkrecordreport";
$route['edit_rework_record/(:any)'] = "admin/edit_rework_record/$1";
$route['printinspectionreportlabel/(:any)'] = "admin/printinspectionreportlabel/$1";
$route['reworkrecordlotnumberrecord/(:any)'] = "admin/reworkrecordlotnumberrecord/$1";
$route['fetchreworkrecordincomingdetailslist/(:any)'] = "admin/fetchreworkrecordincomingdetailslist/$1";
$route['printBuyerdetails/(:any)'] = "admin/printBuyerdetails/$1";
$route['downloadpreexportlabel/(:any)'] = "admin/downloadpreexportlabel/$1";
$route['saverejectionreworkitemdataform'] = "admin/saverejectionreworkitemdataform";
$route['viewreworkrecordreasondata/(:any)'] = "admin/viewreworkrecordreasondata/$1";
$route['deletereworkrecordreasondata'] = "admin/deletereworkrecordreasondata";
$route['storeform'] = "admin/store_form";
$route['addStoreForm'] = "admin/addStoreForm";
$route['admin/getTeamMembers'] = "admin/getTeamMembers";
$route['fetchstoreform'] = "admin/fetchstoreform";
$route['edit_storeform_ticket/(:any)'] = "admin/edit_storeform_ticket/$1";
$route['deletetstoreform'] = "admin/deletetstoreform";
$route['addInstrumentStoreform/(:any)/(:any)'] = 'admin/addInstrumentStoreform/$1/$2';
$route['fetchaddInstrumentStoreform/(:any)/(:any)'] = "admin/fetchaddInstrumentStoreform/$1/$2";
$route['editstoreformqtyassigndata'] = "admin/editstoreformqtyassigndata";
$route['viewassigninstqtytforticket'] = "admin/viewassigninstqtytforticket";
$route['fetchviewassigninstqtytforticket'] = "admin/fetchviewassigninstqtytforticket";
$route['geteditassignqtyitem'] = "admin/geteditassignqtyitem";
$route['deleteassignqty'] = "admin/deleteassignqty";
$route['editstoreformqtyremovedata'] = "admin/editstoreformqtyremovedata";
$route['viewremovedinstqtytforticket'] = "admin/viewremovedinstqtytforticket";
$route['fetchviewremovedinstqtytforticket'] = "admin/fetchviewremovedinstqtytforticket";
$route['printincomingitemdetails/(:any)'] = "admin/printincomingitemdetails/$1";
$route['printreworkrecordlotnumberrecord/(:any)'] = "admin/printreworkrecordlotnumberrecord/$1";
$route['balancestockform'] = "admin/balancestockform";
$route['addnewbalancestock'] = "admin/addnewbalancestock";
$route['deletebalancestock'] = "admin/deletebalancestock";
$route['editbalancestock/(:any)'] = "admin/editbalancestock/$1";
$route['addbalancestockdetails/(:any)'] = "admin/addbalancestockdetails/$1";
$route['deleteBalancedetails'] = "admin/deleteBalancedetails";
$route['printbalancestockdetailslabel/(:any)'] = "admin/printbalancestockdetailslabel/$1";
$route['clonerecordspackinginstraction/(:any)'] = "admin/clonerecordspackinginstraction/$1";

$route['addinstrumentdetailsdata/(:any)'] = "admin/addinstrumentdetailsdata/$1";
$route['viewallinstrumentdetails'] = "admin/viewallinstrumentdetails";
$route['inspectionreportexcel'] = "admin/inspectionreportexcel";



$route['viewopentickets'] = "admin/viewopentickets";
$route['supplier_po_item_attachment/(:any)'] = "admin/supplier_po_item_attachment/$1";
$route['vendor_po_item_attachment/(:any)'] = "admin/vendor_po_item_attachment/$1";

$route['rmtestcertificate'] = "admin/rmtestcertificate";
$route['incomingitemstatusreport'] = "admin/incomingitemstatusreport";
$route['deliverydayscalculationreport'] = "admin/deliverydayscalculationreport";

$route['forgingscarpworkingreport'] = "admin/forgingscarpworkingreport";
$route['addnewforgingscarpworking'] = "admin/addnewforgingscarpworking";

$route['getVendorPOonlyBOMforforgingreportlist'] = "admin/getVendorPOonlyBOMforforgingreportlist";

$route['editforgingscrapreport/(:any)'] = "admin/editforgingscrapreport/$1";
$route['forgingscrapreportitemdetails/(:any)/(:any)'] = "admin/forgingscrapreportitemdetails/$1/$2";

$route['viewforgingscrapreportitemdetails/(:any)/(:any)/(:any)'] = "admin/viewforgingscrapreportitemdetails/$1/$2/$3";

$route['forgingscarpworkingreportexcel'] = "admin/forgingscarpworkingreportexcel";

$route['cleaningform'] = "admin/cleaningform";

$route['addcleaningform'] = "admin/addcleaningform";
$route['fetchcleaninform'] = "admin/fetchcleaninform";


$route['editcleaningform/(:any)'] = "admin/editcleaningform/$1";

$route['checklistreport'] = "admin/checklistreport";
$route['fetchchecklistdata'] = "admin/fetchchecklistdata";
$route['addchecklistreport'] = "admin/addchecklistreport";
$route['editchecklistreport/(:any)'] = "admin/editchecklistreport/$1";
$route['addchecklistpart/(:any)/(:any)'] = "admin/addchecklistpart/$1/$2";
$route['addchecklistpartrecord/(:any)/(:any)'] = "admin/addchecklistpartrecord/$1/$2";

$route['editchecklistpartitemdata/(:any)/(:any)'] = "admin/editchecklistpartitemdata/$1/$2";


$route['checklistpartitemdatavendorincoming/(:any)/(:any)/(:any)'] = "admin/checklistpartitemdatavendorincoming/$1/$2/$3";

$route['addchecklistpartitemdatavendorincoming/(:any)/(:any)/(:any)'] = "admin/addchecklistpartitemdatavendorincoming/$1/$2/$3";

$route['getinspectiondataforchecklistreport'] = "admin/getinspectiondataforchecklistreport";

$route['editchecklistitemincomingreportdata/(:any)'] = "admin/editchecklistitemincomingreportdata/$1";


$route['addchecklistformincominglot/(:any)'] = "admin/addchecklistformincominglot/$1";
$route['getlotdetailsforchecklistincomingdata'] = "admin/getlotdetailsforchecklistincomingdata";
$route['fetechchecklistincominglotnodata/(:any)'] = "admin/fetechchecklistincominglotnodata/$1";
$route['getlotdetailsforeditincomingdata'] = "admin/getlotdetailsforeditincomingdata";

$route['operationmaster'] = 'Admin/operationmaster';
$route['fetchOperation'] = 'Admin/fetchOperation';
$route['addnewOperation'] = 'Admin/addnewOperation';
$route['updateOperation/(:num)'] = 'Admin/updateOperation/$1';
$route['deleteOperation'] = 'Admin/deleteOperation';


$route['machinemaster'] = 'Admin/machinemaster';
$route['fetchMachine'] = 'Admin/fetchMachine';
$route['addnewMachine'] = 'Admin/addnewMachine';
$route['updateMachine/(:num)'] = 'Admin/updateMachine/$1';
$route['deleteMachine'] = 'Admin/deleteMachine';


$route['operatormaster'] = 'Admin/operatormaster';
$route['fetchOperator'] = 'Admin/fetchOperator';
$route['addnewOperator'] = 'Admin/addnewOperator';
$route['updateOperator/(:num)'] = 'Admin/updateOperator/$1';
$route['deleteOperator'] = 'Admin/deleteOperator';


$route['parametermaster'] = 'Admin/parametermaster';
$route['fetchParameter'] = 'Admin/fetchParameter';
$route['addnewParameter'] = 'Admin/addnewParameter';
$route['updateParameter/(:num)'] = 'Admin/updateParameter/$1';
$route['deleteParameter'] = 'Admin/deleteParameter';



$route['countmaster'] = 'Admin/countmaster';
$route['fetchCount'] = 'Admin/fetchCount';
$route['addnewCount'] = 'Admin/addnewCount';
$route['updateCount/(:num)'] = 'Admin/updateCount/$1';
$route['deleteCount'] = 'Admin/deleteCount';




$route['qcinternalaudit'] = 'admin/qcinternalauditlist';
$route['qcinternalauditadd'] = 'admin/qcinternalauditadd';
// $route['qcinternalauditsave'] = 'admin/qcinternalauditsave';
// $route['qcinternalauditedit/(:num)'] = 'admin/qcinternalauditedit/$1';
// $route['qcinternalauditupdate/(:num)'] = 'admin/qcinternalauditupdate/$1';
// $route['qcinternalauditdelete/(:num)'] = 'admin/qcinternalauditdelete/$1';
// $route['qcinternalauditlist'] = 'admin/qcinternalauditlist';

$route['fetchqcinternalauditlist'] = 'admin/fetchqcinternalauditlist';
$route['getBuyerPonumberbyBuyeridforqc'] = 'admin/getBuyerPonumberbyBuyeridforqc';
$route['getBuyerItemsforDisplayBybuyeridforqia'] = 'admin/getBuyerItemsforDisplayBybuyeridforqia';
$route['getbuyeritemdataforforqia'] = 'admin/getbuyeritemdataforforqia';
$route['getincomingItemsforDisplayqulitychecking'] = "admin/getincomingItemsforDisplayqulitychecking";
$route['editqcinternalaudit/(:num)'] = 'admin/editqcinternalaudit/$1';
$route['printchecklistreport/(:num)'] = 'admin/printchecklistreport/$1';



// =====================================
// CNC MASTER ROUTES
// =====================================

$route['cncmaster'] = 'Admin/cncmaster';
$route['fetchCNC'] = 'Admin/fetchCNC';
$route['addnewCNC'] = 'Admin/addnewCNC';
$route['updateCNC/(:num)'] = 'Admin/updateCNC/$1';
$route['deleteCNC'] = 'Admin/deleteCNC';
$route['jobNumberWiseInsertDetails/(:num)'] ='Admin/jobNumberWiseInsertDetails/$1';
$route['saveJobNumberWiseInsertDetails'] ='Admin/saveJobNumberWiseInsertDetails';
// AJAX DROPDOWNS

$route['getVendorPO'] = 'Admin/getVendorPO';
$route['getVendorPart'] = 'Admin/getVendorPart';


$route['addsalestrackingattachment/(:num)'] = 'Admin/addsalestrackingattachment/$1';
$route['saveSalesTrackingAttachment'] = 'Admin/saveSalesTrackingAttachment';
$route['deleteSalesTrackingAttachment'] = 'Admin/deleteSalesTrackingAttachment';


$route['addnewInprocessDimensionalReport/(:num)'] ='Admin/addnewInprocessDimensionalReport/$1';
$route['editInprocessDimensionalReport/(:num)/(:num)'] ='Admin/editInprocessDimensionalReport/$1/$2';
$route['fetchInprocessDimensionalReport'] ='Admin/fetchInprocessDimensionalReport';
$route['saveInprocessDimensionalReport'] ='Admin/saveInprocessDimensionalReport';
$route['deleteInprocessDimensionalReport'] = 'Admin/deleteInprocessDimensionalReport';


$route['inprocessdaimensionalreport/(:num)'] ='Admin/inprocessdaimensionalreport/$1';
$route['addnewInprocessDimensionalReport/(:num)'] ='Admin/addnewInprocessDimensionalReport/$1';
$route['editInprocessDimensionalReport/(:num)/(:num)'] ='Admin/editInprocessDimensionalReport/$1/$2';


$route['hourlyProductionRecord/(:num)'] ='Admin/hourlyProductionRecord/$1';
$route['addHourlyProductionRecord/(:num)'] ='Admin/addHourlyProductionRecord/$1';

// $route['addHourlyProductionRecord/(:num)'] =
//     'Admin/addHourlyProductionRecord/$1';

$route['editHourlyProductionRecord/(:num)/(:num)'] =
    'Admin/editHourlyProductionRecord/$1/$2';

$route['saveHourlyProductionRecord'] =
    'Admin/saveHourlyProductionRecord';

$route['hourlyProductionRecord/(:num)'] =
    'Admin/hourlyProductionRecord/$1';

$route['fetchHourlyProductionRecord'] =
    'Admin/fetchHourlyProductionRecord';

$route['deleteHourlyProductionRecord'] =
    'Admin/deleteHourlyProductionRecord';


//$route['fetchInprocessDimensionalReport'] ='Admin/fetchInprocessDimensionalReport';

//$route['saveInprocessDimensionalReport'] ='Admin/saveInprocessDimensionalReport';

$route['getSetupParameters'] = 'Admin/getSetupParameters';
/* End of file routes.php */
/* Location: ./application/config/routes.php */





<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AnalyticsExportController;
use App\Http\Controllers\ArticleImportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvoirController;
use App\Http\Controllers\BotController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeliveryNotesController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\SenMailController;
use App\Http\Controllers\ReceptionController;
use App\Http\Controllers\TecdocController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\GeneralAccountsController;
use App\Http\Controllers\GoldaController;
use App\Http\Controllers\ImmatController;
use App\Http\Controllers\PayementmodeController;
use App\Http\Controllers\PayementtermController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlanificationTourneeController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseDocumentController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\PurchaseProjectController;
use App\Http\Controllers\PurchaseSettingsController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SalesInvoicesController;
use App\Http\Controllers\SalesReturnController;
use App\Http\Controllers\SoucheController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TourneeLineController;
use App\Http\Controllers\TvaController;
use App\Http\Controllers\TvaGroupController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VoiceCommandController;

use App\Http\Controllers\B2bSettingController;
use App\Http\Controllers\CustomerB2bController;
use App\Http\Controllers\B2bPricingController;
use App\Http\Controllers\DiscountRuleController;
use App\Http\Controllers\EquivalentController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MonthlyInvoicingController;
use App\Http\Controllers\NegobotController;
use App\Http\Controllers\Portal\PortalAuthController;
  use App\Http\Controllers\Portal\PortalCatalogController;
  use App\Http\Controllers\Portal\PortalCartController;
  use App\Http\Controllers\Portal\PortalOrderController;
  use App\Http\Controllers\Portal\PortalAccountController;
use App\Http\Controllers\Portal\PortalBotController;
use App\Http\Controllers\Portal\PortalQuoteController;
use App\Http\Controllers\PortalAnnouncementAdminController;
use App\Http\Controllers\PortalBrandAdminController;
use App\Http\Middleware\PortalAuth;
  use App\Http\Middleware\PortalHeaders;

  use App\Http\Controllers\PortalOrderAdminController;
use App\Http\Controllers\PortalPilotageController;
use App\Http\Controllers\PortalPromotionAdminController;
use App\Http\Controllers\PortalQuoteAdminController;
use App\Http\Controllers\PreparateurController;
use App\Http\Controllers\RadarController;
use App\Http\Controllers\StockIntegrationController;
use App\Models\Arrivage;
use App\Models\Brand;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\PurchaseOrder;
use App\Models\Store;
use App\Models\TvaGroup;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// ── PORTAIL B2B : doit rester AVANT les routes de l'ERP (sinon "/" de l'ERP répond aussi sur le sous-domaine du portail) ──
Route::group(config('portal.domain') ? ['domain' => config('portal.domain')] : ['prefix' => 'portail'], function () {
    Route::middleware([PortalHeaders::class])->group(function () {

        Route::get('/', function () { return redirect()->route(\App\Models\B2bSetting::current()->homeRoute()); });

        // pages publiques (limitées en fréquence contre les essais de mots de passe)
        Route::get('/connexion', [PortalAuthController::class, 'showLogin'])->name('portal.login');
        Route::post('/connexion', [PortalAuthController::class, 'login'])->middleware('throttle:8,1')->name('portal.login.post');
        Route::get('/mot-de-passe-oublie', [PortalAuthController::class, 'showForgot'])->name('portal.forgot');
        Route::post('/mot-de-passe-oublie', [PortalAuthController::class, 'forgot'])->middleware('throttle:5,1')->name('portal.forgot.post');


Route::post('/stripe/webhook', [\App\Http\Controllers\StripeWebhookController::class, 'handle'])->name('stripe.webhook');






        // pages réservées aux clients connectés
        Route::middleware([PortalAuth::class])->group(function () {
            Route::post('/deconnexion', [PortalAuthController::class, 'logout'])->name('portal.logout');
            Route::get('/mot-de-passe', [PortalAuthController::class, 'showPassword'])->name('portal.password');
            Route::post('/mot-de-passe', [PortalAuthController::class, 'updatePassword'])->name('portal.password.update');

            Route::get('/catalogue', [PortalCatalogController::class, 'index'])->name('portal.catalog');

            Route::get('/catalogue/familles', [PortalCatalogController::class, 'families'])->name('portal.families');
            Route::get('/suggestions', [PortalCatalogController::class, 'suggest'])->middleware('throttle:120,1')->name('portal.suggest');


            Route::get('/b2b/marques/{brandId}/familles', [PortalBrandAdminController::class, 'families'])->whereNumber('brandId')->name('b2b.brands.families');

            Route::get('/article/{item}', [PortalCatalogController::class, 'item'])->whereNumber('item')->name('portal.item');
            Route::get('/article/{item}/equivalents', [PortalCatalogController::class, 'equivalents'])->whereNumber('item')->name('portal.equivalents');

            // panier, favoris, liste de références
            Route::get('/panier', [PortalCartController::class, 'summary'])->name('portal.cart');
            Route::post('/panier/ajouter', [PortalCartController::class, 'add'])->middleware('throttle:120,1')->name('portal.cart.add');
            Route::post('/panier/modifier', [PortalCartController::class, 'update'])->middleware('throttle:120,1')->name('portal.cart.update');
            Route::get('/promotions', [\App\Http\Controllers\Portal\PortalPromotionController::class, 'index'])->name('portal.promotions');
            Route::post('/panier/vider', [PortalCartController::class, 'clear'])->name('portal.cart.clear');
            Route::post('/favoris/{item}', [PortalCartController::class, 'favorite'])->whereNumber('item')->name('portal.favorite');
            // commandes
            Route::post('/commande', [PortalOrderController::class, 'store'])->middleware('throttle:10,1')->name('portal.order.store');
            Route::get('/commandes', [PortalOrderController::class, 'index'])->name('portal.orders');
            Route::get('/commandes/{order}', [PortalOrderController::class, 'show'])->whereNumber('order')->name('portal.order');
            Route::post('/commandes/{order}/annuler', [PortalOrderController::class, 'cancel'])->whereNumber('order')->name('portal.order.cancel');
            Route::post('/commandes/{order}/recommander', [PortalOrderController::class, 'reorder'])->whereNumber('order')->middleware('throttle:30,1')->name('portal.order.reorder');
            // espace compte (situation financière, factures, bons de livraison) : réservé aux clients autorisés dans la fiche client
            Route::get('/compte', [PortalAccountController::class, 'index'])->name('portal.account');
            Route::get('/compte/factures', [PortalAccountController::class, 'invoices'])->name('portal.account.invoices');
            Route::get('/compte/factures/{id}', [PortalAccountController::class, 'invoice'])->whereNumber('id')->name('portal.account.invoice');
            Route::get('/compte/factures/{id}/pdf', [PortalAccountController::class, 'invoicePdf'])->whereNumber('id')->middleware('throttle:30,1')->name('portal.account.invoice.pdf');
            Route::get('/compte/bons-livraison', [PortalAccountController::class, 'deliveryNotes'])->name('portal.account.dns');
            Route::get('/compte/bons-livraison/{id}', [PortalAccountController::class, 'deliveryNote'])->whereNumber('id')->name('portal.account.dn');
            Route::get('/compte/bons-livraison/{id}/pdf', [PortalAccountController::class, 'deliveryNotePdf'])->whereNumber('id')->middleware('throttle:30,1')->name('portal.account.dn.pdf');



            // relevé de compte + paiement en ligne
           // relevé de compte + paiement en ligne
            Route::get('/compte/releve', [\App\Http\Controllers\Portal\PortalStatementController::class, 'statement'])->name('portal.statement');
            Route::get('/compte/releve/pdf', [\App\Http\Controllers\Portal\PortalStatementController::class, 'pdf'])->middleware('throttle:30,1')->name('portal.statement.pdf');
            Route::post('/compte/paiement', [\App\Http\Controllers\Portal\PortalStatementController::class, 'payStart'])->middleware('throttle:10,1')->name('portal.pay.start');
            Route::get('/compte/paiement/retour', [\App\Http\Controllers\Portal\PortalStatementController::class, 'payReturn'])->middleware('throttle:30,1')->name('portal.pay.return');
            // mes avoirs
            Route::get('/compte/avoirs', [\App\Http\Controllers\Portal\PortalCreditController::class, 'index'])->name('portal.account.credits');
            Route::get('/compte/avoirs/{id}/pdf', [\App\Http\Controllers\Portal\PortalCreditController::class, 'pdf'])->whereNumber('id')->middleware('throttle:30,1')->name('portal.account.credit.pdf');
            // mon garage
            Route::get('/garage', [\App\Http\Controllers\Portal\PortalGarageController::class, 'index'])->name('portal.garage');
            Route::get('/garage/{id}', [\App\Http\Controllers\Portal\PortalGarageController::class, 'show'])->whereNumber('id')->name('portal.garage.vehicle');
            Route::post('/garage/{id}/kit-vidange', [\App\Http\Controllers\Portal\PortalGarageController::class, 'kit'])->whereNumber('id')->middleware('throttle:10,1')->name('portal.garage.kit');
            // retours / réclamations depuis un bon de livraison
            Route::get('/retours', [\App\Http\Controllers\Portal\PortalReturnController::class, 'index'])->name('portal.returns');
            Route::get('/retours/bl/{id}', [\App\Http\Controllers\Portal\PortalReturnController::class, 'create'])->whereNumber('id')->name('portal.return.new');
            Route::post('/retours', [\App\Http\Controllers\Portal\PortalReturnController::class, 'store'])->middleware('throttle:10,1')->name('portal.return.store');
            Route::get('/retours/{id}', [\App\Http\Controllers\Portal\PortalReturnController::class, 'show'])->whereNumber('id')->name('portal.return');
            Route::post('/retours/{id}/annuler', [\App\Http\Controllers\Portal\PortalReturnController::class, 'cancel'])->whereNumber('id')->middleware('throttle:20,1')->name('portal.return.cancel');
            Route::get('/retours/{id}/fichiers/{fileId}', [\App\Http\Controllers\Portal\PortalReturnController::class, 'file'])->whereNumber('id')->whereNumber('fileId')->middleware('throttle:120,1')->name('portal.return.file');




            // demandes de devis (disponibles aussi en mode « devis seulement »)
            Route::get('/devis', [PortalQuoteController::class, 'index'])->name('portal.quotes');
            Route::get('/devis/nouveau', [PortalQuoteController::class, 'create'])->name('portal.quote.new');
            Route::post('/devis', [PortalQuoteController::class, 'store'])->middleware('throttle:10,1')->name('portal.quote.store');
            Route::get('/devis/{id}', [PortalQuoteController::class, 'show'])->whereNumber('id')->name('portal.quote');
            Route::get('/devis/{id}/pdf', [PortalQuoteController::class, 'pdf'])->whereNumber('id')->middleware('throttle:30,1')->name('portal.quote.pdf');
            Route::get('/devis/erp/{id}/pdf', [PortalQuoteController::class, 'erpPdf'])->whereNumber('id')->middleware('throttle:30,1')->name('portal.quote.erp.pdf');
            Route::post('/vehicules', [\App\Http\Controllers\Portal\PortalVehicleController::class, 'add'])->middleware('throttle:20,1')->name('portal.vehicle.add');
            Route::post('/devis/plaque', [PortalQuoteController::class, 'plate'])->middleware('throttle:20,1')->name('portal.quote.plate');
            Route::get('/devis/{id}/fichiers/{fileId}', [PortalQuoteController::class, 'file'])->whereNumber('id')->whereNumber('fileId')->middleware('throttle:120,1')->name('portal.quote.file');
            Route::post('/devis/{id}/fichiers', [PortalQuoteController::class, 'addFiles'])->whereNumber('id')->middleware('throttle:20,1')->name('portal.quote.files');
            Route::post('/devis/{id}/renegocier', [PortalQuoteController::class, 'negotiate'])->whereNumber('id')->middleware('throttle:20,1')->name('portal.quote.negotiate');
            Route::post('/devis/{id}/accepter', [PortalQuoteController::class, 'accept'])->whereNumber('id')->middleware('throttle:20,1')->name('portal.quote.accept');
            Route::post('/devis/{id}/refuser', [PortalQuoteController::class, 'decline'])->whereNumber('id')->middleware('throttle:20,1')->name('portal.quote.decline');
            Route::post('/devis/{id}/annuler', [PortalQuoteController::class, 'cancel'])->whereNumber('id')->middleware('throttle:20,1')->name('portal.quote.cancel');
            Route::post('/liste-references', [PortalCartController::class, 'bulk'])->middleware('throttle:30,1')->name('portal.bulk');



            // ── Assistant du portail client : à coller dans routes/web.php, dans le groupe  Route::middleware([PortalAuth::class])->group(function () { … }) ──
// (et ajouter en haut :  use App\Http\Controllers\Portal\PortalBotController;)
Route::post('/assistant', [PortalBotController::class, 'ask'])->middleware('throttle:20,1')->name('portal.assistant');

        });
    });
});

Route::get('/login', [AuthController::class, 'loginFormAdmin'])->name('login.form');
Route::post('/login', [AuthController::class, 'loginFormAdmin'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées par le middleware personnalisé
Route::middleware(['auth', 'single.session'])->group(function () {



Route::get('/items/search', [ItemController::class, 'search'])->name('items.search');
Route::get('/items/searchforstock', [ItemController::class, 'searchforstock'])->name('items.searchforstock');

Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('dashboard');


// pointer
Route::post('/invoice-lines/{id}/toggle-pointed', [SalesController::class, 'togglePointed'])->name('invoice_lines.toggle_pointed');
Route::post('/delivery-note-lines/{id}/toggle-pointed', [DeliveryNotesController::class, 'togglePointed'])->name('delivery_note_lines.toggle_pointed');



Route::get('/articles', [ItemController::class, 'index'])->name('articles.index');
Route::get('/articles/{id}/stock-modal', [ItemController::class, 'stockModal'])->whereNumber('id')->name('articles.stock_modal');


Route::post('/items', [ItemController::class, 'store'])->name('items.store');
Route::delete('/items/{id}', [ItemController::class, 'destroy'])->name('items.destroy');

Route::post('/articles/suppression-lot/apercu', [\App\Http\Controllers\ArticleBulkDeleteController::class, 'preview'])->name('items.bulk.preview');
Route::post('/articles/suppression-lot', [\App\Http\Controllers\ArticleBulkDeleteController::class, 'destroy'])->name('items.bulk.destroy');
Route::get('/articles/suppression-lot/sauvegarde/{id}', [\App\Http\Controllers\ArticleBulkDeleteController::class, 'backup'])->whereNumber('id')->name('items.bulk.backup');

Route::put('/items/{id}', [ItemController::class, 'update'])->name('items.update');

Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');
Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
Route::put('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
Route::get('/category/{id}/subcategories', [CategoryController::class, 'subcategoriesByCategory'])->name('subcategory.byCategory');
Route::post('/subcategory', [CategoryController::class, 'storeSubcategory'])->name('subcategory.store');
Route::put('/subcategory/{id}', [CategoryController::class, 'updateSubcategory'])->name('subcategory.update');
Route::delete('/subcategory/{id}', [CategoryController::class, 'destroySubcategory'])->name('subcategory.destroy');

Route::get('/grouptvas', [TvaController::class, 'index'])->name('grouptva.index');
Route::post('/grouptva', [TvaController::class, 'store'])->name('grouptva.store');
Route::delete('/grouptva/{id}', [TvaController::class, 'destroy'])->name('grouptva.destroy');
Route::put('/grouptva/{id}', [TvaController::class, 'update'])->name('grouptva.update');

Route::get('/groupremises', [DiscountController::class, 'index'])->name('groupremise.index');
Route::post('/groupremise', [DiscountController::class, 'store'])->name('groupremise.store');
Route::delete('/groupremise/{id}', [DiscountController::class, 'destroy'])->name('groupremise.destroy');
Route::put('/groupremise/{id}', [DiscountController::class, 'update'])->name('groupremise.update');

Route::get('/paymentmodes', [PayementmodeController::class, 'index'])->name('paymentmode.index');
Route::post('/paymentmode', [PayementmodeController::class, 'store'])->name('paymentmode.store');
Route::delete('/paymentmode/{id}', [PayementmodeController::class, 'destroy'])->name('paymentmode.destroy');
Route::put('/paymentmode/{id}', [PayementmodeController::class, 'update'])->name('paymentmode.update');

Route::get('/paymentterms', [PayementtermController::class, 'index'])->name('paymentterm.index');
Route::post('/paymentterm', [PayementtermController::class, 'store'])->name('paymentterm.store');
Route::delete('/paymentterm/{id}', [PayementtermController::class, 'destroy'])->name('paymentterm.destroy');
Route::put('/paymentterm/{id}', [PayementtermController::class, 'update'])->name('paymentterm.update');


Route::get('/souches', [SoucheController::class, 'index'])->name('souches.index');
Route::post('/souche', [SoucheController::class, 'store'])->name('souche.store');
Route::delete('/souche/{id}', [SoucheController::class, 'destroy'])->name('souche.destroy');
Route::put('/souche/{id}', [SoucheController::class, 'update'])->name('souche.update');




 // ── Espace équipe (permission team_space vérifiée dans le contrôleur) ──
    Route::get('/equipe', [\App\Http\Controllers\TeamSpaceController::class, 'index'])->name('team.index');
    Route::post('/equipe/dossiers', [\App\Http\Controllers\TeamSpaceController::class, 'folderStore'])->name('team.folder.store');
    Route::delete('/equipe/dossiers/{id}', [\App\Http\Controllers\TeamSpaceController::class, 'folderDestroy'])->name('team.folder.destroy');
    Route::post('/equipe/documents', [\App\Http\Controllers\TeamSpaceController::class, 'docStore'])->name('team.doc.store');
    Route::get('/equipe/documents/{id}/fichier', [\App\Http\Controllers\TeamSpaceController::class, 'docFile'])->name('team.doc.file');
    Route::post('/equipe/documents/{id}/epingler', [\App\Http\Controllers\TeamSpaceController::class, 'docPin'])->name('team.doc.pin');
    Route::delete('/equipe/documents/{id}', [\App\Http\Controllers\TeamSpaceController::class, 'docDestroy'])->name('team.doc.destroy');
    Route::post('/equipe/astuces', [\App\Http\Controllers\TeamSpaceController::class, 'tipStore'])->name('team.tip.store');
    Route::post('/equipe/astuces/{id}/utile', [\App\Http\Controllers\TeamSpaceController::class, 'tipVote'])->name('team.tip.vote');
    Route::delete('/equipe/astuces/{id}', [\App\Http\Controllers\TeamSpaceController::class, 'tipDestroy'])->name('team.tip.destroy');

    Route::post('/equipe/bulletins', [\App\Http\Controllers\TeamSpaceController::class, 'payslipStore'])->name('team.payslip.store');
    Route::get('/equipe/documents/{id}/ouvrir', [\App\Http\Controllers\TeamSpaceController::class, 'docGo'])->name('team.doc.go');
    Route::post('/equipe/documents/{id}/lu', [\App\Http\Controllers\TeamSpaceController::class, 'docRead'])->name('team.doc.read');
    Route::post('/equipe/tout-lu', [\App\Http\Controllers\TeamSpaceController::class, 'readAll'])->name('team.read.all');
    Route::post('/equipe/acces', [\App\Http\Controllers\TeamSpaceController::class, 'aclUpdate'])->name('team.acl.update');
    Route::post('/equipe/reglages', [\App\Http\Controllers\TeamSpaceController::class, 'settingsSave'])->name('team.settings.save');
    Route::get('/equipe/reglages/apercu', [\App\Http\Controllers\TeamSpaceController::class, 'retentionPreview'])->name('team.retention.preview');

Route::get('/compta/controle', [\App\Http\Controllers\AccountingCheckController::class, 'index'])->name('acccheck.index');
    Route::post('/compta/controle/appliquer', [\App\Http\Controllers\AccountingCheckController::class, 'apply'])->name('acccheck.apply');

    Route::get('/compta/export', [\App\Http\Controllers\AccountingExportController::class, 'index'])->name('accexport.index');
Route::get('/compta/export/telecharger', [\App\Http\Controllers\AccountingExportController::class, 'download'])->name('accexport.download');
Route::post('/compta/export/reglages', [\App\Http\Controllers\AccountingExportController::class, 'settingsSave'])->name('accexport.settings');




Route::get('/units', [UnitController::class, 'index'])->name('unit.index');
Route::post('/unit', [UnitController::class, 'store'])->name('unit.store');
Route::delete('/unit/{id}', [UnitController::class, 'destroy'])->name('unit.destroy');
Route::put('/unit/{id}', [UnitController::class, 'update'])->name('unit.update');

Route::get('/brands', [BrandController::class, 'index'])->name('brand.index');
Route::post('/brand', [BrandController::class, 'store'])->name('brand.store');
Route::delete('/brand/{id}', [BrandController::class, 'destroy'])->name('brand.destroy');
Route::put('/brand/{id}', [BrandController::class, 'update'])->name('brand.update');


Route::get('/customers', [CustomerController::class, 'index'])->name('customer.index');
// créer un client depuis la page vente
Route::get('/newcustomer', [CustomerController::class, 'newforsale'])->name('customer.new');

Route::post('/customer', [CustomerController::class, 'store'])->name('customer.store');
Route::delete('/customer/{id}', [CustomerController::class, 'destroy'])->name('customer.destroy');
Route::put('/customer/{id}', [CustomerController::class, 'update'])->name('customer.update');
// Nouveau
Route::get('/customers/form-options', [CustomerController::class, 'formOptions'])->name('customers.form-options');
Route::post('/customers/quick-store', [CustomerController::class, 'quickStore'])->name('customers.quick-store');



// Vehicle routes vehicule
Route::post('/customers/{customer}/vehicles', [CustomerController::class, 'storeVehicle'])->name('customer.vehicle.store');
Route::delete('/customers/{customer}/vehicles/{vehicle}', [CustomerController::class, 'destroyVehicle'])->name('customer.vehicle.destroy');
Route::get('/customers/{customer}/vehicles/{vehicle}/catalog', [CustomerController::class, 'viewCatalog'])->name('customer.vehicle.catalog');


Route::get('/suppliers', [SupplierController::class, 'index'])->name('supplier.index');
Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
Route::put('/supplier/{id}', [SupplierController::class, 'update'])->name('supplier.update');



Route::get('/magasins', [StoreController::class, 'index'])->name('magasin.index');
Route::post('/magasin', [StoreController::class, 'store'])->name('magasin.store');
Route::delete('/magasin/{id}', [StoreController::class, 'destroy'])->name('magasin.destroy');
Route::put('/magasin/{id}', [StoreController::class, 'update'])->name('magasin.update');


Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
Route::get('/purchases/list', [PurchaseController::class, 'list'])->name('purchases.list');
Route::get('/purchases/{id}/edit', [PurchaseController::class, 'edit'])->name('purchases.edit');
Route::put('/purchases/{numdoc}', [PurchaseController::class, 'update'])->name('purchases.update');

Route::put('/purchases/{id}/validate', [PurchaseController::class, 'validateOrder'])->name('purchases.validate');
Route::get('/purchases/export', [PurchaseController::class, 'export'])->name('purchases.export');
Route::get('/purchases/{id}/export', [PurchaseController::class, 'exportSingle'])->name('purchases.export_single');

Route::get('/purchases/{id}/return', [PurchaseController::class, 'createReturn'])->name('purchases.return.create');
Route::post('/purchases/{id}/return', [PurchaseController::class, 'storeReturn'])->name('purchases.return.store');
Route::post('/returns/{id}/cancel', [PurchaseController::class, 'cancelReturnAction'])->whereNumber('id')->name('purchases.return.cancel');





Route::get('/purchase-documents/create', [PurchaseDocumentController::class, 'create'])->name('purchase_docs.create');
Route::get('/purchase-documents/items',  [PurchaseDocumentController::class, 'searchItems'])->name('purchase_docs.items');
Route::post('/purchase-documents',       [PurchaseDocumentController::class, 'store'])->name('purchase_docs.store');

// Excel : modèle, export des lignes saisies, import (page nouvelle commande achat)
Route::get('/purchase-documents/excel-template',  [PurchaseDocumentController::class, 'downloadTemplate'])->name('purchase_docs.template');
Route::post('/purchase-documents/export-lines',   [PurchaseDocumentController::class, 'exportLines'])->name('purchase_docs.export');
Route::post('/purchase-documents/import-lines',   [PurchaseDocumentController::class, 'importLines'])->name('purchase_docs.import');

// Assistant prix de vente (propositions, puis application après validation)
Route::post('/purchase-documents/price-review',  [PurchaseDocumentController::class, 'priceReview'])->name('purchase_docs.price_review');
Route::post('/purchase-documents/apply-prices',  [PurchaseDocumentController::class, 'applyPrices'])->name('purchase_docs.apply_prices');

// Aide à la décision (projet / commande)
Route::get('/purchase-documents/insights',      [PurchaseDocumentController::class, 'insights'])->name('purchase_docs.insights');
Route::get('/purchase-documents/replenishment', [PurchaseDocumentController::class, 'replenishment'])->name('purchase_docs.replenishment');










Route::post('/invoices/legacy',            [PurchaseController::class, 'storeLegacyInvoice'])->name('invoices.legacy_store');
Route::post('/invoices/{id}/validate',     [PurchaseController::class, 'validateInvoiceAction'])->whereNumber('id')->name('invoices.validate');
Route::put('/invoices/{id}/header',        [PurchaseController::class, 'updateInvoiceHeaderAction'])->whereNumber('id')->name('invoices.header');
Route::post('/invoices/{id}/cancel',       [PurchaseController::class, 'cancelInvoiceAction'])->whereNumber('id')->name('invoices.cancel');

// Retours d'achat — annulation (même groupe que les routes /purchases/{id}/return)
Route::post('/returns/{id}/cancel', [PurchaseController::class, 'cancelReturnAction'])->whereNumber('id')->name('purchases.return.cancel');

// Avoirs d'achat — validation / annulation
Route::post('/notes/{id}/validate', [PurchaseController::class, 'validateNoteAction'])->whereNumber('id')->name('notes.validate');
Route::post('/notes/{id}/cancel',   [PurchaseController::class, 'cancelNoteAction'])->whereNumber('id')->name('notes.cancel');

// Retours d'achat — page unique « Nouveau retour fournisseur »
Route::get('/purchase-returns/new',               [PurchaseController::class, 'newReturn'])->name('purchases.return.new');
Route::get('/purchase-returns/orders',            [PurchaseController::class, 'returnOrders'])->name('purchases.return.orders');
Route::get('/purchase-returns/orders/{id}/lines', [PurchaseController::class, 'returnOrderLines'])->whereNumber('id')->name('purchases.return.lines');











Route::get('/purchase-documents/create', [PurchaseDocumentController::class, 'create'])->name('purchase_docs.create');
Route::get('/purchase-documents/items',  [PurchaseDocumentController::class, 'searchItems'])->name('purchase_docs.items');
Route::post('/purchase-documents',       [PurchaseDocumentController::class, 'store'])->name('purchase_docs.store');

// Excel : modèle, export des lignes saisies, import (page nouvelle commande achat)
Route::get('/purchase-documents/excel-template',  [PurchaseDocumentController::class, 'downloadTemplate'])->name('purchase_docs.template');
Route::post('/purchase-documents/export-lines',   [PurchaseDocumentController::class, 'exportLines'])->name('purchase_docs.export');
Route::post('/purchase-documents/import-lines',   [PurchaseDocumentController::class, 'importLines'])->name('purchase_docs.import');





// avis de retrait
Route::post('/purchases/{id}/withdrawal_notice', [PurchaseController::class, 'withdrawalNotice'])->name('purchases.withdrawal_notice');



Route::get('/purchaseprojects/list', [PurchaseProjectController::class, 'list'])->name('purchaseprojects.list');
Route::get('/purchaseprojects', [PurchaseProjectController::class, 'index'])->name('purchaseprojects.index');
Route::post('/purchaseprojects', [PurchaseProjectController::class, 'store'])->name('purchaseprojects.store');
Route::post('/purchaseprojects/import', [PurchaseProjectController::class, 'import'])->name('purchaseprojects.import');
Route::get('/purchaseprojects/export-template', [PurchaseProjectController::class, 'exportTemplate'])->name('purchaseprojects.export-template');
Route::post('/purchaseprojects/{projectId}/convert', [PurchaseProjectController::class, 'createOrderPurchaseFromProjectPurchase'])->name('purchaseprojects.convert');
Route::get('/purchaseprojects/{projectId}/edit', [PurchaseProjectController::class, 'edit'])->name('purchaseprojects.edit');
Route::post('/purchaseprojects/{projectId}/update', [PurchaseProjectController::class, 'update'])->name('purchaseprojects.update');

Route::get('/purchaseprojects/{projectId}/export', [PurchaseProjectController::class, 'exportSingle'])->name('purchaseprojects.export_single');
Route::get('/purchaseprojects/export', [PurchaseProjectController::class, 'export'])->name('purchaseprojects.export');



Route::get('/articles/export', [ItemController::class, 'export'])->name('articles.export');
Route::get('/purchases/{id}/print', [PurchaseController::class, 'printSingle'])->name('purchases.print_single');

Route::get('/company-information', [PurchaseController::class, 'companyInformation'])->name('company_information.edit');
Route::post('/company-information', [PurchaseController::class, 'storeCompanyInformation'])->name('company_information.store');




Route::get('/purchase-settings', [PurchaseSettingsController::class, 'index'])->name('purchase-settings.index');
Route::put('/purchase-settings', [PurchaseSettingsController::class, 'store'])->name('purchase-settings.store');
Route::match(['get', 'post'], '/returns/search', [PurchaseController::class, 'searchReturns'])->name('returns.search');



Route::get('/purchase-documents/create', [PurchaseDocumentController::class, 'create'])->name('purchase_docs.create');
Route::get('/purchase-documents/items',  [PurchaseDocumentController::class, 'searchItems'])->name('purchase_docs.items');
Route::post('/purchase-documents',       [PurchaseDocumentController::class, 'store'])->name('purchase_docs.store');






Route::get('/returns', [PurchaseController::class, 'returnsList'])->name('returns.list');
Route::get('/returns/{id}', [PurchaseController::class, 'showReturn'])->name('purchases.return.show');
Route::get('/returns/export', [PurchaseController::class, 'exportReturns'])->name('returns.export');
Route::get('/returns/{id}/export', [PurchaseController::class, 'exportSingleReturn'])->name('returns.export_single');
Route::get('/returns/{id}/print', [PurchaseController::class, 'printSingleReturn'])->name('returns.print_single');





Route::get('notes', [PurchaseController::class, 'notesList'])->name('notes.list');

Route::get('notes/create/from-return', [PurchaseController::class, 'createNoteFromReturn'])->name('notes.create_from_return');
Route::get('notes/create/from-invoice', [PurchaseController::class, 'createNoteFromInvoice'])->name('notes.create_from_invoice');
Route::post('notes/get-return-lines', [PurchaseController::class, 'getReturnLines'])->name('notes.get_return_lines');
Route::post('notes/get-invoice-lines', [PurchaseController::class, 'getInvoiceLines'])->name('notes.get_invoice_lines');

Route::post('/notes/store', function (Request $request) {
    $controller = app(PurchaseController::class);
    if ($request->type === 'from_return') {
        return $controller->storeReturnNote($request);
    }
    return $controller->storeInvoiceNote($request);
})->name('notes.store');



Route::get('notes/{id}/edit', [PurchaseController::class, 'editNote'])->name('notes.edit');
Route::put('notes/{numdoc}', [PurchaseController::class, 'updateNote'])->name('notes.update');
Route::get('notes/{id}/show', [PurchaseController::class, 'showNote'])->name('notes.show');
Route::get('notes/{id}/export', [PurchaseController::class, 'exportSingleNote'])->name('notes.exportSingle');
Route::get('notes/export', [PurchaseController::class, 'exportNotes'])->name('notes.export');
Route::get('notes/{id}/print', [PurchaseController::class, 'printSingleNote'])->name('notes.printSingle');


Route::post('/notes/{id}/validate', [PurchaseController::class, 'validateNoteAction'])->whereNumber('id')->name('notes.validate');
Route::post('/notes/{id}/cancel',   [PurchaseController::class, 'cancelNoteAction'])->whereNumber('id')->name('notes.cancel');


Route::get('/invoices/search', [PurchaseController::class, 'searchInvoices'])->name('invoices.search');


Route::get('/receptions',               [ReceptionController::class, 'index'])->name('receptions.index');
Route::get('/receptions/create',        [ReceptionController::class, 'create'])->name('receptions.create');       // ?order_id=
Route::get('/receptions/lookup',        [ReceptionController::class, 'lookup'])->name('receptions.lookup');       // scan : code / code-barres
Route::post('/receptions',              [ReceptionController::class, 'store'])->name('receptions.store');
Route::post('/receptions/invoice',      [ReceptionController::class, 'invoice'])->name('receptions.invoice');     // facturer 1 ou plusieurs réceptions
Route::get('/receptions/{id}',          [ReceptionController::class, 'show'])->whereNumber('id')->name('receptions.show');
Route::get('/receptions/{id}/edit',     [ReceptionController::class, 'edit'])->whereNumber('id')->name('receptions.edit');
Route::put('/receptions/{id}',          [ReceptionController::class, 'update'])->whereNumber('id')->name('receptions.update');
Route::post('/receptions/{id}/cancel',  [ReceptionController::class, 'cancel'])->whereNumber('id')->name('receptions.cancel');
Route::get('/receptions/{id}/pdf',      [ReceptionController::class, 'generatePdf'])->whereNumber('id')->name('receptions.pdf');
Route::get('/receptions/{id}/generate-pdf', [ReceptionController::class, 'generatePdf'])->whereNumber('id')->name('receptions.generate_pdf'); // ancien nom conservé




Route::post('/magasin/generate-locations', [StoreController::class, 'generateLocations'])->name('generate.locations');


Route::get('/purchase-invoices/create', [PurchaseInvoiceController::class, 'create'])->name('purchase_invoices.create');


    // Factures achat
    Route::get('/invoices', [PurchaseController::class, 'invoicesList'])->name('invoices.list');
    Route::get('/invoices/create/direct/{order}', [PurchaseController::class, 'createDirectInvoice'])->name('invoices.create_direct');
    Route::get('/invoices/create/grouped', [PurchaseController::class, 'createGroupedInvoice'])->name('invoices.create_grouped');
    Route::get('/invoices/create/free', [PurchaseController::class, 'createFreeInvoice'])->name('invoices.create_free');
    Route::post('/invoices', [PurchaseController::class, 'storeInvoice'])->name('invoices.store');
    Route::get('/invoices/{id}/edit', [PurchaseController::class, 'editInvoice'])->name('invoices.edit');
    Route::put('/invoices/{numdoc}', [PurchaseController::class, 'updateInvoice'])->name('invoices.update');
    Route::get('/invoices/{id}/export', [PurchaseController::class, 'exportSingleInvoice'])->name('invoices.export_single');
    Route::get('/invoices/{id}/print', [PurchaseController::class, 'printSingleInvoice'])->name('invoices.print_single');


Route::post('/invoices/legacy',            [PurchaseController::class, 'storeLegacyInvoice'])->name('invoices.legacy_store');
Route::post('/invoices/{id}/validate',     [PurchaseController::class, 'validateInvoiceAction'])->whereNumber('id')->name('invoices.validate');
Route::put('/invoices/{id}/header',        [PurchaseController::class, 'updateInvoiceHeaderAction'])->whereNumber('id')->name('invoices.header');
Route::post('/invoices/{id}/cancel',       [PurchaseController::class, 'cancelInvoiceAction'])->whereNumber('id')->name('invoices.cancel');




    Route::post('/invoices/legacy',            [PurchaseController::class, 'storeLegacyInvoice'])->name('invoices.legacy_store');
Route::post('/invoices/{id}/validate',     [PurchaseController::class, 'validateInvoiceAction'])->whereNumber('id')->name('invoices.validate');
Route::put('/invoices/{id}/header',        [PurchaseController::class, 'updateInvoiceHeaderAction'])->whereNumber('id')->name('invoices.header');
Route::post('/invoices/{id}/cancel',       [PurchaseController::class, 'cancelInvoiceAction'])->whereNumber('id')->name('invoices.cancel');




Route::get('/invoices/export', [PurchaseController::class, 'exportinvoices'])->name('invoices.export');
Route::get('/purchases/search', [PurchaseController::class, 'search'])->name('purchases.search');

Route::get('/setting', function () {
            return view('parametres');
    });


Route::post('/stock/update', [StockController::class, 'updateOrCreate'])->name('stock.update');
Route::post('/stock/movement', [StockMovementController::class, 'store'])->name('stock.movement.store');











// la partie vente

// Sales Orders
    Route::get('/sales', [SalesController::class, 'list'])->name('sales.list');
        Route::get('/devislist', [SalesController::class, 'devislist'])->name('sales.devislist');

    Route::get('/sales/create', [SalesController::class, 'index'])->name('sales.create');

    Route::delete('/devislist/{id}', [\App\Http\Controllers\DevisDeleteController::class, 'destroy'])
         ->whereNumber('id')->name('sales.devis.destroy');

    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');
    Route::get('/sales/{id}/edit', [SalesController::class, 'edit'])->name('sales.edit');
    Route::put('/sales/{numdoc}', [SalesController::class, 'update'])->name('sales.update');
    Route::post('/sales/{id}/validate', [SalesController::class, 'validateOrder'])->name('sales.validate');
    Route::get('/sales/{id}/validation-preview', [SalesController::class, 'validationPreview'])->whereNumber('id')->name('sales.validation_preview');
    Route::post('/sales/{id}/generate', [SalesController::class, 'generateDocuments'])->whereNumber('id')->name('sales.generate');

    Route::get('/sales/group-delivery/preview', [\App\Http\Controllers\GroupedDeliveryController::class, 'preview'])->name('sales.group.preview');
    Route::post('/sales/group-delivery', [\App\Http\Controllers\GroupedDeliveryController::class, 'store'])->name('sales.group.store');

    Route::delete('/sales/{id}', [SalesController::class, 'destroyDraft'])->whereNumber('id')->name('sales.destroy');
Route::get('/export/{id}', [SalesController::class, 'exportSingle'])->name('sales.export_single');
    Route::get('/sales/print/{id}', [SalesController::class, 'printSingle'])->name('sales.print_single');

Route::get('/sales/printsansref/{id}', [SalesController::class, 'printSinglesansref'])->name('sales.print_singlesansref');


    Route::get('/items/stock-details', [SalesController::class, 'stockDetails'])->name('items.stock.details');




        Route::post('/salesdevis', [SalesController::class, 'storedevis'])->name('devis.store');
        Route::post('/salescommande', [SalesController::class, 'storecommande'])->name('commande.store');







Route::prefix('delivery_notes')->group(function () {
    Route::get('/list', [DeliveryNotesController::class, 'list'])->name('delivery_notes.list');
    Route::get('/export/{id}', [DeliveryNotesController::class, 'exportSingle'])->name('delivery_notes.export_single');
    Route::get('/print/{id}', [DeliveryNotesController::class, 'printSingle'])->name('delivery_notes.print_single');

        Route::get('/{id}/edit', [DeliveryNotesController::class, 'edit'])->name('delivery_notes.edit');
    Route::put('/{id}', [DeliveryNotesController::class, 'update'])->name('delivery_notes.update');
Route::post('/delivery_notes/{id}/validate', [DeliveryNotesController::class, 'markAsValidated'])->name('delivery_notes.validate');
Route::post('/delivery_notes/{id}/ship', [DeliveryNotesController::class, 'markAsShipped'])->name('delivery_notes.ship');

    Route::put('/delivery_notes/{id}/cancel', [DeliveryNotesController::class, 'cancel'])->name('delivery_notes.cancel');

// imprimer bordereau d envoi
Route::post('/delivery_notes/{id}/shipping_note', [DeliveryNotesController::class, 'shippingNote'])->name('delivery_notes.shipping_note');

        Route::get('/returns/list', [DeliveryNotesController::class, 'returnsList'])->name('delivery_notes.salesreturns.list');
    Route::get('/{id}/returns/create', [DeliveryNotesController::class, 'createReturn'])->name('delivery_notes.salesreturns.create');
    Route::post('/{id}/returns', [DeliveryNotesController::class, 'storeReturn'])->name('delivery_notes.salesreturns.store');
    Route::get('/returns/{id}', [DeliveryNotesController::class, 'showReturn'])->name('delivery_notes.salesreturns.show');
    Route::get('/returns/{id}/export', [DeliveryNotesController::class, 'exportSingleReturn'])->name('delivery_notes.salesreturns.export_single');
    Route::get('/returns/{id}/print', [DeliveryNotesController::class, 'printSingleReturn'])->name('delivery_notes.salesreturns.print_single');
    Route::get('/returns/{id}/edit', [DeliveryNotesController::class, 'editReturn'])->name('delivery_notes.returns.edit');
    Route::put('/returns/{id}', [DeliveryNotesController::class, 'updateReturn'])->name('delivery_notes.returns.update');
    

});

Route::post('/purchase/{id}/ship', [PurchaseController::class, 'markAsShipped'])->name('purchase.ship');



    // Delivery Notes
    Route::get('/sales/delivery/create', [SalesController::class, 'createDirectDeliveryNote'])->name('sales.delivery.create');
    Route::post('/sales/delivery', [SalesController::class, 'storeDirectDeliveryNote'])->name('sales.delivery.store');



// 1. Création RAPIDE depuis une simple immatriculation (API plaque ou fallback)
// Route pour créer/retrouver un véhicule par plaque (depuis le BL)
Route::get('/customers/{customer}/vehicles/from-plate', [CustomerController::class, 'storeFromPlate'])
    ->name('customers.vehicles.from-plate');

// 2. Création COMPLÈTE via TecDoc (le modal classique)
Route::post('/customers/{customer}/vehicles/quick-store', [CustomerController::class, 'quickStoreVehicle'])
    ->name('customers.vehicles.quick-store');

    Route::post('/customers/{customer}/vehicles/quick-store-free', [\App\Http\Controllers\VehicleFreeController::class, 'store'])
    ->name('customers.vehicles.quick-store-free');



// Sales Invoices
Route::get('/salesinvoices', [SalesInvoicesController::class, 'invoicesList'])->name('salesinvoices.index');
Route::get('/salesinvoices/create_direct/{deliveryNoteId}', [SalesInvoicesController::class, 'createDirectInvoice'])->name('salesinvoices.create_direct');
Route::post('/salesinvoices/store_direct/{deliveryNoteId}', [SalesInvoicesController::class, 'storeDirectInvoice'])->name('salesinvoices.store_direct');
Route::get('/salesinvoices/create_grouped', [SalesInvoicesController::class, 'createGroupedInvoice'])->name('salesinvoices.create_grouped');
Route::post('/salesinvoices/store_grouped', [SalesInvoicesController::class, 'storeGroupedInvoice'])->name('salesinvoices.store_grouped');
Route::get('/salesinvoices/create_free', [SalesInvoicesController::class, 'createFreeInvoice'])->name('salesinvoices.create_free');
Route::post('/salesinvoices/store_free', [SalesInvoicesController::class, 'storeFreeInvoice'])->name('salesinvoices.store_free');
Route::get('/salesinvoices/{id}/edit', [SalesInvoicesController::class, 'editInvoice'])->name('salesinvoices.edit');
Route::put('/salesinvoices/{numdoc}', [SalesInvoicesController::class, 'updateInvoice'])->name('salesinvoices.update');
Route::put('/salesinvoices/{id}/paid', [SalesInvoicesController::class, 'markAsPaid'])->name('salesinvoices.markAsPaid');

Route::get('/salesinvoices/monthly', [MonthlyInvoicingController::class, 'index'])->name('salesinvoices.monthly');
   Route::get('/salesinvoices/monthly/preview', [MonthlyInvoicingController::class, 'preview'])->name('salesinvoices.monthly.preview');
   Route::post('/salesinvoices/monthly/generate', [MonthlyInvoicingController::class, 'generate'])->name('salesinvoices.store_monthly');

Route::get('/salesinvoices/{id}/print', [SalesInvoicesController::class, 'printSingleInvoice'])->name('salesinvoices.print');
Route::get('/salesinvoices/{id}/printduplicata', [SalesInvoicesController::class, 'printSingleInvoiceduplicata'])->name('salesinvoices.printduplicata');
Route::get('/salesinvoices/{id}/printsansref', [SalesInvoicesController::class, 'printSingleInvoicesansref'])->name('salesinvoices.printsansref');
Route::get('/salesinvoices/{id}/printsansrem', [SalesInvoicesController::class, 'printSingleInvoicesansrem'])->name('salesinvoices.printsansrem');
Route::get('/salesinvoices/{id}/printsans2', [SalesInvoicesController::class, 'printSingleInvoicesans2'])->name('salesinvoices.printsans2');

Route::get('/salesinvoices/{id}/export', [SalesInvoicesController::class, 'exportSingleInvoice'])->name('salesinvoices.export_single');
Route::get('/salesinvoices/export', [SalesInvoicesController::class, 'exportInvoices'])->name('salesinvoices.export');
Route::get('/salesinvoices/export-comptable', [SalesInvoicesController::class, 'exportComptable'])
    ->name('salesinvoices.export.comptable');

Route::get('/sales/orders/search', [SalesInvoicesController::class, 'search'])->name('sales.orders.search');




// Analyse comportement clients
Route::get('/customers/behavior', [AnalyticsController::class, 'customerBehavior'])->name('customer.behavior');   // ou le middleware que tu utilises pour l'admin


Route::post('/delivery-notes/{id}/mark-uninvoiced', [SalesInvoicesController::class, 'markAsUninvoiced'])
    ->name('delivery_notes.mark_uninvoiced');


    Route::get('/delivery_notes/{id}/correction', [\App\Http\Controllers\DeliveryNoteCorrectionController::class, 'show'])->name('delivery_notes.correct.show');
Route::post('/delivery_notes/{id}/correction', [\App\Http\Controllers\DeliveryNoteCorrectionController::class, 'save'])->name('delivery_notes.correct.save');



// Payments reglement
Route::get('/paymentlist', [PaymentController::class, 'index'])->name('payments.index');
Route::get('/paymentlist/export/pdf', [PaymentController::class, 'exportPdf'])->name('payments.export_pdf');
Route::get('/paymentlist/export/excel', [PaymentController::class, 'exportExcel'])->name('payments.export_excel');
Route::post('/salesinvoices/{id}/pay', [PaymentController::class, 'makePayment'])->name('salesinvoices.make_payment');
Route::post('/purchaseinvoices/{id}/pay', [PaymentController::class, 'makePaymentPurchase'])->name('purchaseinvoices.make_payment');
Route::put('/purchaseinvoices/{id}/mark-as-paid', [PaymentController::class, 'markAsPaid'])->name('purchaseinvoices.markAsPaid');

    Route::post('/salesnotes/{id}/make_payment', [PaymentController::class, 'makePaymentSalesNote'])->name('salesnotes.make_payment');
 Route::post('/notes/{id}/make_payment', [PaymentController::class, 'makePaymentPurchaseNote'])->name('notes.make_payment');


 Route::post('/payments/{payment}/transfer', [PaymentController::class, 'transfer'])->name('payments.transfer');
Route::delete('/transfers/{transfer}/cancel', [PaymentController::class, 'cancelTransfer'])->name('payments.cancel_transfer');
// New routes for deposit and withdraw
Route::post('/payments/deposit', [PaymentController::class, 'deposit'])->name('payments.deposit');
Route::post('/payments/withdraw', [PaymentController::class, 'withdraw'])->name('payments.withdraw');

// annulation reglement 
Route::post('/payments/{id}/cancel', [PaymentController::class, 'cancelPayment'])->name('payments.cancel');


// mail messages
Route::post('/salesinvoices/{id}/send-email', [SalesInvoicesController::class, 'sendEmail'])->name('salesinvoices.sendEmail');
Route::post('/salesinvoices/{id}/send-order-ready', 
    [SalesInvoicesController::class, 'sendOrderReadyEmail'])
    ->name('salesinvoices.sendOrderReadyEmail');

    Route::post('/salesorder/{id}/send-email', [SalesInvoicesController::class, 'sendEmailorder'])->name('salesorder.sendEmail');

    Route::post('/salesorderwithoutref/{id}/send-email', [SalesInvoicesController::class, 'sendEmailorderwithoutref'])->name('salesorder.sendEmailwithoutref');

    Route::post('/bl/{id}/send-email', [SalesInvoicesController::class, 'sendEmailbl'])->name('bl.sendEmail');




    // routes/web.php
Route::post('/articles/mass-update-discount', [ItemController::class, 'massUpdateDiscount'])
    ->name('articles.mass-update-discount');


    
 
// General Accounts Routes
Route::get('/generalaccounts', [GeneralAccountsController::class, 'index'])->name('generalaccounts.index');
Route::post('/generalaccounts', [GeneralAccountsController::class, 'store'])->name('generalaccounts.store');
Route::put('/generalaccounts/{id}', [GeneralAccountsController::class, 'update'])->name('generalaccounts.update');
Route::delete('/generalaccounts/{id}', [GeneralAccountsController::class, 'destroy'])->name('generalaccounts.destroy');

Route::get('/generalaccounts/{id}/reconcile', [GeneralAccountsController::class, 'reconcile'])->name('generalaccounts.reconcile');
Route::post('/generalaccounts/{id}/reconcile', [GeneralAccountsController::class, 'storeReconciliation'])->name('generalaccounts.storeReconciliation');
Route::get('/generalaccounts/{id}/transactions', [GeneralAccountsController::class, 'transactions'])->name('generalaccounts.transactions');




Route::get('/customers/export', [CustomerController::class, 'export'])->name('customers.export');


    Route::get('/customers/import/template', [\App\Http\Controllers\CustomerImportController::class, 'template'])->name('customers.import.template');
    Route::post('/customers/import/preview', [\App\Http\Controllers\CustomerImportController::class, 'preview'])->middleware('throttle:30,1')->name('customers.import.preview');
    Route::post('/customers/import',         [\App\Http\Controllers\CustomerImportController::class, 'import'])->middleware('throttle:10,1')->name('customers.import');


Route::get('/suppliers/export', [SupplierController::class, 'export'])->name('suppliers.export');






// routes factures fournisseurs
Route::post('/invoices/{id}/upload_supplier_invoice', [PurchaseController::class, 'uploadSupplierInvoice'])->name('invoices.upload_supplier_invoice');
Route::get('/invoices/{id}/download_supplier_invoice', [PurchaseController::class, 'downloadSupplierInvoice'])->name('invoices.download_supplier_invoice');
Route::delete('/invoices/{id}/delete_supplier_invoice', [PurchaseController::class, 'deleteSupplierInvoice'])->name('invoices.delete_supplier_invoice');


// ecriture client historique client
Route::get('/customers/{customer}/accounting-entries', [CustomerController::class, 'getAccountingEntries'])->name('customer.accounting-entries');
// ecriture toutes client historique client
Route::get('/allcustomers/accounting-entries', [CustomerController::class, 'getAllAccountingEntries'])->name('allcustomer.accounting-entries');
// ecriture toutes client historique client HT pour compte general vente marchandises
Route::get('/allcustomers/accounting-entriesHT', [CustomerController::class, 'getAllAccountingEntriesHT'])->name('allcustomer.accounting-entriesHT');


// ecriture client historique fournisseurs
Route::get('/suppliers/{customer}/accounting-entries', [SupplierController::class, 'getAccountingEntries'])->name('supplier.accounting-entries');
// ecriture toutes fournisseur historique client
Route::get('/allcsuppliers/accounting-entries', [SupplierController::class, 'getAllAccountingEntries'])->name('allsupplier.accounting-entries');
// ecriture toutes client historique client HT pour compte general vente marchandises
Route::get('/allcsuppliers/accounting-entriesHT', [SupplierController::class, 'getAllAccountingEntriesHT'])->name('allsupplier.accounting-entriesHT');

// ecriture compte tva collectée
Route::get('/TVA/accounting-entries', [GeneralAccountsController::class, 'getAllAccountingEntriesTVA'])->name('TVA.accounting-entries');
// ecriture compte tva déductible
Route::get('/TVAD/accounting-entries', [GeneralAccountsController::class, 'getAllAccountingEntriesTVAD'])->name('TVAD.accounting-entries');
// ecriture compte stock
Route::get('/stock/accounting-entries', [GeneralAccountsController::class, 'getAllAccountingEntriesStock'])->name('stock.accounting-entries');
Route::get('/stock/accounting-entries/export', [GeneralAccountsController::class, 'exportStockEntries'])
    ->name('stock.accounting-entries.export');




// recherche client 
Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');

// validation comptable
Route::post('/payments/{payment}/validate', [PaymentController::class, 'validatePayment'])
    ->name('payments.validate');



    // routes pour test new recherche immatr
    Route::get('/vehicle/catalog', [ImmatController::class, 'index'])->name('vehicle.catalog.form');
Route::post('/vehicle/catalog/fetch', [ImmatController::class, 'fetchByPlate'])->name('vehicle.catalog.fetch');
Route::post('/tecdoc/search-by-plate', [VehicleController::class, 'searchByPlate'])->name('tecdoc.search.plate');

//Routes pour Nego bot negobot
Route::get('/voice-command', [VoiceCommandController::class, 'sendSentenceToModel'])->name('predict');
Route::post('/chat-bot', [BotController::class, 'callBot'])->name('chat-bot');


// Sales Notes (Avoirs)
// Route::get('/salesnotes/create_from_return', [SalesInvoicesController::class, 'createReturnNote'])->name('salesnotes.create_return');
// Route::post('/salesnotes/store_return', [SalesInvoicesController::class, 'storeReturnNote'])->name('salesnotes.store_return');
// Route::get('/salesnotes/create_from_invoice', [SalesInvoicesController::class, 'createInvoiceNote'])->name('salesnotes.create_invoice');
// Route::post('/salesnotes/store_invoice', [SalesInvoicesController::class, 'storeInvoiceNote'])->name('salesnotes.store_invoice');
// Route::get('/salesnotes/return/lines', [SalesInvoicesController::class, 'getReturnLines'])->name('salesnotes.return_lines');
// Route::get('/salesnotes/invoice/lines', [SalesInvoicesController::class, 'getInvoiceLines'])->name('salesnotes.invoice_lines');
// Route::get('/salesnotes', [SalesInvoicesController::class, 'notesList'])->name('salesnotes.list');
// Route::get('/salesnotes/{id}/print', [SalesInvoicesController::class, 'printSingleNote'])->name('salesnotes.print_single');
// Route::get('/salesnotes/{id}/export', [SalesInvoicesController::class, 'printSingleNote'])->name('salesnotes.export_single');

// Sales Notes (Avoirs) avoir vente nouveau
Route::get('/salesnotes/source/documents', [SalesInvoicesController::class, 'getSourceDocuments'])->name('salesnotes.source.documents');
Route::get('/salesnotes/source/lines', [SalesInvoicesController::class, 'getSourceLines'])->name('salesnotes.source.lines');
Route::get('/salesnotes/create', [SalesInvoicesController::class, 'createSalesNote'])->name('salesnotes.create');
Route::post('/salesnotes/store', [SalesInvoicesController::class, 'storeSalesNote'])->name('salesnotes.store_sales_note');



// Retour vente libre (non lié à un BL)
Route::get('/delivery_notes/returns/free/create', [SalesReturnController::class, 'createFree'])
    ->name('delivery_notes.returns.free.create');

Route::post('/delivery_notes/returns/free/store', [SalesReturnController::class, 'storeFree'])
    ->name('delivery_notes.returns.free.store');


    

    Route::get('/salesnotes/list', [SalesInvoicesController::class, 'notesList'])->name('salesnotes.list');
    Route::get('/salesnotes/edit/{id}', [SalesInvoicesController::class, 'editSalesNote'])->name('salesnotes.edit');
    Route::put('/salesnotes/update/{id}', [SalesInvoicesController::class, 'updateSalesNote'])->name('salesnotes.update');
    Route::get('/salesnotes/export', [SalesInvoicesController::class, 'exportNotes'])->name('salesnotes.export');
    Route::get('/salesnotes/export/{id}', [SalesInvoicesController::class, 'exportSingleNote'])->name('salesnotes.export_single');
    Route::get('/salesnotes/print/{id}', [SalesInvoicesController::class, 'printSingleNote'])->name('salesnotes.print_single');
Route::get('/salesnotes/export-comptable', [SalesInvoicesController::class, 'exportNotesComptable'])
    ->name('salesnotes.export.comptable');

    Route::get('/vehicles/{vehicle}/history', [VehicleController::class, 'index'])
     ->name('vehicles.history');
Route::get('/vehicles/{vehicle}/history/pdf', [VehicleController::class, 'pdf'])->name('vehicles.history.pdf');





Route::post('/sales/delivery/store-and-invoice', [SalesController::class, 'storedeliveryandinvoice'])->name('sales.delivery.store_and_invoice');


    // Quotes - projet de commande
    Route::get('/sales/quotes', [SalesController::class, 'quotesList'])->name('sales.quotes.list');
    Route::get('/sales/quotes/create', [SalesController::class, 'createQuote'])->name('sales.quotes.create');
    Route::post('/sales/quotes', [SalesController::class, 'storeQuote'])->name('sales.quotes.store');
    Route::post('/sales/quotes/{id}/convert', [SalesController::class, 'convertQuoteToOrder'])->name('sales.quotes.convert');
    Route::get('/sales/quotes/{id}/export', [SalesController::class, 'exportSingleQuote'])->name('sales.quotes.export');
    Route::get('/sales/quotes/{id}/print', [SalesController::class, 'printSingleQuote'])->name('sales.quotes.print');



// suivi livraison
    Route::get('/planification-tournee', [PlanificationTourneeController::class, 'index'])->name('planification.tournee.index');
    Route::get('/planification-tournee/creer', [PlanificationTourneeController::class, 'create'])->name('planification.tournee.create');
    Route::post('/planification-tournee', [PlanificationTourneeController::class, 'store'])->name('planification.tournee.store');
    Route::get('/planification-tournee/{id}/editer', [PlanificationTourneeController::class, 'edit'])->name('planification.tournee.edit');
    Route::put('/planification-tournee/{id}', [PlanificationTourneeController::class, 'update'])->name('planification.tournee.update');
    Route::delete('/planification-tournee/{id}', [PlanificationTourneeController::class, 'destroy'])->name('planification.tournee.destroy');
    Route::get('/planification-tournee/planning-chauffeur', [PlanificationTourneeController::class, 'planningChauffeur'])->name('planification.tournee.planning.chauffeur');
    Route::post('/planification-tournee/scan', [PlanificationTourneeController::class, 'scan'])->name('planification.tournee.scan');
    Route::post('/planification-tournee/{id}/valider', [PlanificationTourneeController::class, 'valider'])->name('planification.tournee.valider');
    Route::get('/planification-tournee/rapport', [PlanificationTourneeController::class, 'rapport'])->name('planification.tournee.rapport');








    // Search Routes
    Route::get('/sales/search', [SalesController::class, 'search'])->name('sales.search');
    Route::get('/sales/items/search', [SalesController::class, 'searchItems'])->name('sales.items.search');


    Route::get('/sales/items/quick-check',   [\App\Http\Controllers\SalesQuickItemController::class, 'check'])->middleware('throttle:120,1')->name('sales.items.quick_check');
    Route::post('/sales/items/quick-store',  [\App\Http\Controllers\SalesQuickItemController::class, 'store'])->middleware('throttle:30,1')->name('sales.items.quick_store');
    Route::post('/sales/items/quick-rename', [\App\Http\Controllers\SalesQuickItemController::class, 'rename'])->middleware('throttle:60,1')->name('sales.items.quick_rename');



Route::get('/sales/stats', [\App\Http\Controllers\SalesStatsController::class, 'index'])->name('sales.stats');
Route::get('/sales/stats/export', [\App\Http\Controllers\SalesStatsController::class, 'export'])->name('sales.stats.export');
Route::get('/sales/stats/section/{section}', [\App\Http\Controllers\SalesStatsController::class, 'section'])->name('sales.stats.section');
    Route::get('/sales/items/{itemId}/history', [SalesController::class, 'itemHistory'])->name('sales.items.history');


    Route::get('/sales/items/companions', [\App\Http\Controllers\SalesCompanionController::class, 'index'])->name('sales.items.companions');

    Route::get('/sales/customers/{customer}/last-prices', [\App\Http\Controllers\CustomerLastPriceController::class, 'index'])->name('sales.customers.last-prices');


Route::get('/analytics', [AnalyticsController::class, 'index'])
    ->name('analytics');



// Conversion devis → commande vente
Route::post('/sales/convert-devis/{id}', [SalesController::class, 'convertDevisToCommande'])
     ->name('sales.convert-devis');
     






// ── Portail B2B : paramètres (à placer dans le groupe auth, à côté de Route::get('/setting', …)) ──
// + en haut de web.php :  use App\Http\Controllers\B2bSettingController;
Route::get('/b2b/settings', [B2bSettingController::class, 'edit'])->name('b2b.settings.edit');
Route::post('/b2b/settings', [B2bSettingController::class, 'update'])->name('b2b.settings.update');
Route::post('/b2b/settings/test-printer', [B2bSettingController::class, 'testPrinter'])->name('b2b.settings.test_printer');
Route::post('/b2b/settings/test-mail', [B2bSettingController::class, 'testMail'])->name('b2b.settings.test_mail');

Route::post('/b2b/settings/regenerate-token', [B2bSettingController::class, 'regenerateToken'])->name('b2b.settings.regenerate_token');
Route::get('/b2b/settings/print-status', [B2bSettingController::class, 'printStatus'])->name('b2b.settings.print_status');

// ── Accès B2B dans la fiche client : à placer dans le groupe auth (avant/après les routes /customers existantes) ──
// + en haut de web.php :  use App\Http\Controllers\CustomerB2bController;
Route::get('/customers/{customer}/b2b', [CustomerB2bController::class, 'show'])->name('customer.b2b.show');
Route::post('/customers/{customer}/b2b/settings', [CustomerB2bController::class, 'saveSettings'])->name('customer.b2b.settings');
Route::post('/customers/{customer}/b2b/users', [CustomerB2bController::class, 'storeUser'])->name('customer.b2b.users.store');
Route::post('/customers/{customer}/b2b/users/{user}/status/{status}', [CustomerB2bController::class, 'setStatus'])->name('customer.b2b.users.status');
Route::post('/customers/{customer}/b2b/users/{user}/reset-password', [CustomerB2bController::class, 'resetPassword'])->name('customer.b2b.users.reset');
Route::delete('/customers/{customer}/b2b/users/{user}', [CustomerB2bController::class, 'destroyUser'])->name('customer.b2b.users.destroy');


// ── Simulateur de prix B2B : à placer dans le groupe auth, à côté des routes b2b.settings.* ──
// + en haut de web.php :  use App\Http\Controllers\B2bPricingController;
Route::get('/b2b/pricing/customers', [B2bPricingController::class, 'searchCustomers'])->name('b2b.pricing.customers');
Route::get('/b2b/pricing/items', [B2bPricingController::class, 'searchItems'])->name('b2b.pricing.items');
Route::post('/b2b/pricing/simulate', [B2bPricingController::class, 'simulate'])->name('b2b.pricing.simulate');









// ── Commandes portail (côté ERP) : à placer dans le groupe auth de web.php ──
// + en haut :  use App\Http\Controllers\PortalOrderAdminController;
Route::get('/b2b/orders', [PortalOrderAdminController::class, 'index'])->name('b2b.orders');
Route::get('/b2b/orders/data', [PortalOrderAdminController::class, 'data'])->name('b2b.orders.data');
Route::get('/b2b/orders/count', [PortalOrderAdminController::class, 'count'])->name('b2b.orders.count');
Route::get('/b2b/orders/{order}', [PortalOrderAdminController::class, 'show'])->whereNumber('order')->name('b2b.orders.show');
Route::post('/b2b/orders/{order}/update', [PortalOrderAdminController::class, 'update'])->whereNumber('order')->name('b2b.orders.update');
Route::post('/b2b/orders/{order}/validate', [PortalOrderAdminController::class, 'validateOrder'])->whereNumber('order')->name('b2b.orders.validate');
Route::post('/b2b/orders/{order}/refuse', [PortalOrderAdminController::class, 'refuse'])->whereNumber('order')->name('b2b.orders.refuse');
Route::post('/b2b/orders/{order}/note', [PortalOrderAdminController::class, 'note'])->whereNumber('order')->name('b2b.orders.note');
Route::post('/b2b/orders/{order}/reprint', [PortalOrderAdminController::class, 'reprint'])->whereNumber('order')->name('b2b.orders.reprint');
Route::post('/b2b/orders/{order}/retry-erp', [PortalOrderAdminController::class, 'retryErp'])->whereNumber('order')->name('b2b.orders.retry_erp');


Route::get('/b2b/quotes', [PortalQuoteAdminController::class, 'index'])->name('b2b.quotes');
Route::get('/b2b/quotes/data', [PortalQuoteAdminController::class, 'data'])->name('b2b.quotes.data');
Route::get('/b2b/quotes/count', [PortalQuoteAdminController::class, 'count'])->name('b2b.quotes.count');
Route::get('/b2b/quotes/items', [PortalQuoteAdminController::class, 'itemsSearch'])->name('b2b.quotes.items');
Route::get('/b2b/quotes/{quote}/pdf', [PortalQuoteAdminController::class, 'pdf'])->whereNumber('quote')->name('b2b.quotes.pdf');
Route::post('/b2b/quotes/{quote}/erp', [PortalQuoteAdminController::class, 'toErp'])->whereNumber('quote')->name('b2b.quotes.erp');
Route::get('/b2b/quotes/{quote}', [PortalQuoteAdminController::class, 'show'])->whereNumber('quote')->name('b2b.quotes.show');
Route::post('/b2b/quotes/{quote}/update', [PortalQuoteAdminController::class, 'update'])->whereNumber('quote')->name('b2b.quotes.update');
Route::post('/b2b/quotes/{quote}/decline', [PortalQuoteAdminController::class, 'decline'])->whereNumber('quote')->name('b2b.quotes.decline');
Route::get('/b2b/quotes/{quote}/files/{file}', [PortalQuoteAdminController::class, 'file'])->whereNumber('quote')->whereNumber('file')->name('b2b.quotes.file');
Route::post('/b2b/quotes/{quote}/files', [PortalQuoteAdminController::class, 'uploadFiles'])->whereNumber('quote')->name('b2b.quotes.files.upload');
Route::post('/b2b/quotes/{quote}/files/{file}/delete', [PortalQuoteAdminController::class, 'deleteFile'])->whereNumber('quote')->whereNumber('file')->name('b2b.quotes.files.delete');
Route::post('/b2b/quotes/{quote}/note', [PortalQuoteAdminController::class, 'note'])->whereNumber('quote')->name('b2b.quotes.note');

Route::get('/b2b/paiements', [\App\Http\Controllers\PortalPaymentAdminController::class, 'index'])->name('b2b.payments');
Route::get('/b2b/retours', [\App\Http\Controllers\PortalReturnAdminController::class, 'index'])->name('b2b.returns');
Route::get('/b2b/retours/{id}', [\App\Http\Controllers\PortalReturnAdminController::class, 'show'])->whereNumber('id')->name('b2b.returns.show');
Route::post('/b2b/retours/{id}/accepter', [\App\Http\Controllers\PortalReturnAdminController::class, 'accept'])->whereNumber('id')->name('b2b.returns.accept');
Route::post('/b2b/retours/{id}/refuser', [\App\Http\Controllers\PortalReturnAdminController::class, 'refuse'])->whereNumber('id')->name('b2b.returns.refuse');
Route::post('/b2b/retours/{id}/cloturer', [\App\Http\Controllers\PortalReturnAdminController::class, 'done'])->whereNumber('id')->name('b2b.returns.done');
Route::get('/b2b/retours/{id}/fichiers/{fileId}', [\App\Http\Controllers\PortalReturnAdminController::class, 'file'])->whereNumber('id')->whereNumber('fileId')->name('b2b.returns.file');



Route::get('/b2b/promotions', [PortalPromotionAdminController::class, 'index'])->name('b2b.promotions');
Route::get('/b2b/promotions/data', [PortalPromotionAdminController::class, 'data'])->name('b2b.promotions.data');
Route::get('/b2b/promotions/items', [PortalPromotionAdminController::class, 'items'])->name('b2b.promotions.items');
Route::post('/b2b/promotions/import', [PortalPromotionAdminController::class, 'import'])->middleware('throttle:20,1')->name('b2b.promotions.import');
Route::get('/b2b/promotions/modele', [PortalPromotionAdminController::class, 'template'])->name('b2b.promotions.template');
Route::post('/b2b/promotions/resolve', [PortalPromotionAdminController::class, 'resolve'])->name('b2b.promotions.resolve');
Route::post('/b2b/promotions/save', [PortalPromotionAdminController::class, 'save'])->name('b2b.promotions.create');
Route::get('/b2b/promotions/{id}', [PortalPromotionAdminController::class, 'show'])->whereNumber('id')->name('b2b.promotions.show');
Route::post('/b2b/promotions/{id}/save', [PortalPromotionAdminController::class, 'save'])->whereNumber('id')->name('b2b.promotions.save');
Route::get('/b2b/promotions/{id}/recipients', [PortalPromotionAdminController::class, 'recipientsData'])->whereNumber('id')->name('b2b.promotions.recipients');
Route::post('/b2b/promotions/{id}/notify', [PortalPromotionAdminController::class, 'notify'])->whereNumber('id')->middleware('throttle:60,1')->name('b2b.promotions.notify');
Route::post('/b2b/promotions/{id}/toggle', [PortalPromotionAdminController::class, 'toggle'])->whereNumber('id')->name('b2b.promotions.toggle');
Route::post('/b2b/promotions/{id}/delete', [PortalPromotionAdminController::class, 'destroy'])->whereNumber('id')->name('b2b.promotions.delete');
// ── Pilotage portail (ERP) : à placer dans le groupe « auth » de web.php, à côté des routes /b2b/promotions ──
// + en haut de web.php :  use App\Http\Controllers\PortalPilotageController;
Route::get('/b2b/pilotage', [PortalPilotageController::class, 'index'])->name('b2b.pilotage');
Route::get('/b2b/pilotage/data', [PortalPilotageController::class, 'data'])->name('b2b.pilotage.data');
Route::get('/b2b/pilotage/introuvables.csv', [PortalPilotageController::class, 'exportMissing'])->name('b2b.pilotage.missing');

// ── Marques vedettes du portail (ERP) : groupe « auth » de web.php ──
Route::get('/b2b/marques', [PortalBrandAdminController::class, 'index'])->name('b2b.brands');
Route::get('/b2b/marques/data', [PortalBrandAdminController::class, 'data'])->name('b2b.brands.data');
Route::post('/b2b/marques/add', [PortalBrandAdminController::class, 'add'])->name('b2b.brands.add');
Route::post('/b2b/marques/auto', [PortalBrandAdminController::class, 'auto'])->name('b2b.brands.auto');
Route::post('/b2b/marques/order', [PortalBrandAdminController::class, 'order'])->name('b2b.brands.order');

Route::get('/b2b/marques/{brandId}/familles', [PortalBrandAdminController::class, 'families'])->whereNumber('brandId')->name('b2b.brands.families');

Route::post('/b2b/marques/{id}/raccourcis', [PortalBrandAdminController::class, 'shortcutSave'])->whereNumber('id')->name('b2b.brands.shortcut.add');
Route::post('/b2b/marques/{id}/raccourcis/{sid}', [PortalBrandAdminController::class, 'shortcutSave'])->whereNumber('id')->whereNumber('sid')->name('b2b.brands.shortcut.save');
Route::post('/b2b/marques/raccourcis/{sid}/actif', [PortalBrandAdminController::class, 'shortcutToggle'])->whereNumber('sid')->name('b2b.brands.shortcut.toggle');
Route::delete('/b2b/marques/raccourcis/{sid}', [PortalBrandAdminController::class, 'shortcutDestroy'])->whereNumber('sid')->name('b2b.brands.shortcut.delete');


Route::get('/b2b/marques/raccourcis/modele', [\App\Http\Controllers\PortalBrandPinController::class, 'template'])->name('b2b.brands.pins.template');
Route::get('/b2b/marques/raccourcis/recherche-articles', [\App\Http\Controllers\PortalBrandPinController::class, 'search'])->name('b2b.brands.pins.search');
Route::get('/b2b/marques/raccourcis/{sid}/articles', [\App\Http\Controllers\PortalBrandPinController::class, 'index'])->whereNumber('sid')->name('b2b.brands.pins');
Route::post('/b2b/marques/raccourcis/{sid}/articles', [\App\Http\Controllers\PortalBrandPinController::class, 'add'])->whereNumber('sid')->name('b2b.brands.pins.add');
Route::delete('/b2b/marques/raccourcis/{sid}/articles', [\App\Http\Controllers\PortalBrandPinController::class, 'clear'])->whereNumber('sid')->name('b2b.brands.pins.clear');
Route::delete('/b2b/marques/raccourcis/{sid}/articles/{itemId}', [\App\Http\Controllers\PortalBrandPinController::class, 'remove'])->whereNumber('sid')->whereNumber('itemId')->name('b2b.brands.pins.remove');
Route::post('/b2b/marques/raccourcis/{sid}/import', [\App\Http\Controllers\PortalBrandPinController::class, 'import'])->whereNumber('sid')->middleware('throttle:20,1')->name('b2b.brands.pins.import');


Route::post('/b2b/marques/{id}/save', [PortalBrandAdminController::class, 'save'])->whereNumber('id')->name('b2b.brands.save');
Route::delete('/b2b/marques/{id}', [PortalBrandAdminController::class, 'destroy'])->whereNumber('id')->name('b2b.brands.delete');

// ── Message du jour (ERP) : groupe « auth » de web.php ──
Route::get('/b2b/message-du-jour', [PortalAnnouncementAdminController::class, 'index'])->name('b2b.announcements');
Route::get('/b2b/message-du-jour/data', [PortalAnnouncementAdminController::class, 'data'])->name('b2b.announcements.data');
Route::post('/b2b/message-du-jour/save', [PortalAnnouncementAdminController::class, 'save'])->name('b2b.announcements.create');
Route::post('/b2b/message-du-jour/{id}/save', [PortalAnnouncementAdminController::class, 'save'])->whereNumber('id')->name('b2b.announcements.save');
Route::post('/b2b/message-du-jour/{id}/toggle', [PortalAnnouncementAdminController::class, 'toggle'])->whereNumber('id')->name('b2b.announcements.toggle');
Route::delete('/b2b/message-du-jour/{id}', [PortalAnnouncementAdminController::class, 'destroy'])->whereNumber('id')->name('b2b.announcements.delete');


   Route::get('/parametres/modules', [\App\Http\Controllers\ModuleSettingsController::class, 'index'])->name('modules.settings');
   Route::post('/parametres/modules', [\App\Http\Controllers\ModuleSettingsController::class, 'save'])->name('modules.settings.save');

   Route::get('/parametres/paiement-en-ligne', [\App\Http\Controllers\PortalPaySettingsController::class, 'index'])->name('onlinepay.settings');
   Route::post('/parametres/paiement-en-ligne', [\App\Http\Controllers\PortalPaySettingsController::class, 'save'])->name('onlinepay.settings.save');
   Route::post('/parametres/paiement-en-ligne/test', [\App\Http\Controllers\PortalPaySettingsController::class, 'test'])->name('onlinepay.settings.test');


// ── Inventaires de stock (ERP) : à coller dans le groupe « auth » de web.php, juste après les routes /b2b/marques ──
// + en haut de web.php :  use App\Http\Controllers\InventoryController;
Route::get('/inventaires', [InventoryController::class, 'index'])->name('inventories.index');
Route::get('/inventaires/estimation', [InventoryController::class, 'estimate'])->middleware('throttle:120,1')->name('inventories.estimate');
Route::post('/inventaires', [InventoryController::class, 'store'])->middleware('throttle:20,1')->name('inventories.store');
Route::get('/inventaires/{id}', [InventoryController::class, 'show'])->whereNumber('id')->name('inventories.show');
Route::get('/inventaires/{id}/lignes', [InventoryController::class, 'lines'])->whereNumber('id')->name('inventories.lines');
Route::get('/inventaires/{id}/trouver', [InventoryController::class, 'find'])->whereNumber('id')->middleware('throttle:600,1')->name('inventories.find');
Route::post('/inventaires/{id}/compter', [InventoryController::class, 'count'])->whereNumber('id')->middleware('throttle:900,1')->name('inventories.count');
Route::post('/inventaires/{id}/ajouter', [InventoryController::class, 'addLine'])->whereNumber('id')->middleware('throttle:120,1')->name('inventories.addline');
Route::get('/inventaires/{id}/apercu', [InventoryController::class, 'preview'])->whereNumber('id')->name('inventories.preview');
Route::post('/inventaires/{id}/valider', [InventoryController::class, 'validateInventory'])->whereNumber('id')->middleware('throttle:10,1')->name('inventories.validate');
Route::post('/inventaires/{id}/annuler', [InventoryController::class, 'cancel'])->whereNumber('id')->middleware('throttle:20,1')->name('inventories.cancel');
Route::get('/inventaires/{id}/export', [InventoryController::class, 'export'])->whereNumber('id')->middleware('throttle:30,1')->name('inventories.export');
Route::get('/inventaires/{id}/chercher', [InventoryController::class, 'searchItems'])->whereNumber('id')->middleware('throttle:300,1')->name('inventories.search');
Route::post('/inventaires/{id}/associer', [InventoryController::class, 'associate'])->whereNumber('id')->middleware('throttle:60,1')->name('inventories.associate');

// ── Espace préparateur : à coller dans le groupe « auth » de web.php (avec les routes inventaire) ──
Route::get('/preparateur', [PreparateurController::class, 'home'])->name('preparateur.home');

// ── NEGOBOT (assistant IA) : à coller dans le groupe « auth » de web.php ──
// + en haut de web.php :  use App\Http\Controllers\NegobotController;
// + SUPPRIMER l'ancienne ligne :  Route::view('/voice', 'voice');   (remplacée ci-dessous)
Route::get('/negobot', [NegobotController::class, 'page'])->name('negobot.page');
Route::post('/negobot/ask', [NegobotController::class, 'ask'])->middleware('throttle:20,1')->name('negobot.ask');
Route::redirect('/voice', '/negobot');
Route::get('/negobot/pulse', [NegobotController::class, 'pulse'])->middleware('throttle:30,1')->name('negobot.pulse');
Route::post('/negobot/quick', [NegobotController::class, 'quick'])->middleware('throttle:60,1')->name('negobot.quick');


// ── Équivalents d'articles, Radar : à coller dans le groupe « auth » de web.php ──
// + en haut de web.php :
//   use App\Http\Controllers\EquivalentController;
//   use App\Http\Controllers\RadarController;
Route::get('/equivalents', [EquivalentController::class, 'index'])->name('equivalents.index');
Route::get('/equivalents/recherche', [EquivalentController::class, 'search'])->middleware('throttle:240,1')->name('equivalents.search');
Route::get('/equivalents/article', [EquivalentController::class, 'show'])->middleware('throttle:240,1')->name('equivalents.show');
Route::post('/equivalents/compteurs', [EquivalentController::class, 'counts'])->middleware('throttle:120,1')->name('equivalents.counts');
Route::post('/equivalents/lier', [EquivalentController::class, 'link'])->middleware('throttle:120,1')->name('equivalents.link');
Route::post('/equivalents/delier', [EquivalentController::class, 'unlink'])->middleware('throttle:120,1')->name('equivalents.unlink');
Route::get('/equivalents/suggestions', [EquivalentController::class, 'suggest'])->middleware('throttle:30,1')->name('equivalents.suggest');
Route::post('/equivalents/suggestions', [EquivalentController::class, 'applySuggestions'])->middleware('throttle:60,1')->name('equivalents.apply');
Route::post('/equivalents/import', [EquivalentController::class, 'import'])->middleware('throttle:10,1')->name('equivalents.import');
Route::get('/equivalents/modele', [EquivalentController::class, 'template'])->name('equivalents.template');
Route::get('/radar', [RadarController::class, 'index'])->name('radar.index');
Route::post('/radar/recalculer', [RadarController::class, 'rebuild'])->middleware('throttle:20,1')->name('radar.rebuild');
Route::post('/equivalents/indices', [EquivalentController::class, 'hints'])->middleware('throttle:300,1')->name('equivalents.hints');



// ── Règles de remise par groupe client : à coller dans le groupe « auth » de web.php ──
// + en haut de web.php :  use App\Http\Controllers\DiscountRuleController;
Route::get('/remises/regles', [DiscountRuleController::class, 'index'])->name('discount_rules.index');
Route::post('/remises/regles', [DiscountRuleController::class, 'store'])->name('discount_rules.store');
Route::post('/remises/regles/estimer', [DiscountRuleController::class, 'estimate'])->middleware('throttle:120,1')->name('discount_rules.estimate');
Route::get('/remises/regles/simuler', [DiscountRuleController::class, 'simulate'])->middleware('throttle:60,1')->name('discount_rules.simulate');
Route::get('/remises/regles/clients', [DiscountRuleController::class, 'customers'])->middleware('throttle:120,1')->name('discount_rules.customers');
Route::put('/remises/regles/{id}', [DiscountRuleController::class, 'update'])->whereNumber('id')->name('discount_rules.update');
Route::delete('/remises/regles/{id}', [DiscountRuleController::class, 'destroy'])->whereNumber('id')->name('discount_rules.destroy');
Route::post('/remises/regles/{id}/basculer', [DiscountRuleController::class, 'toggle'])->whereNumber('id')->name('discount_rules.toggle');
// Vente interne et fiche article (tous les utilisateurs connectés)
Route::post('/remises/taux', [DiscountRuleController::class, 'rates'])->middleware('throttle:240,1')->name('discount_rules.rates');
Route::get('/remises/article', [DiscountRuleController::class, 'article'])->middleware('throttle:120,1')->name('discount_rules.article');



// ── Intégration stock : à coller dans le groupe « auth » de web.php ──
Route::get('/stock/integration', [StockIntegrationController::class, 'index'])->name('stock_integration.index');
Route::get('/stock/integration/modele', [StockIntegrationController::class, 'template'])->name('stock_integration.template');
Route::post('/stock/integration/apercu', [StockIntegrationController::class, 'preview'])->middleware('throttle:20,1')->name('stock_integration.preview');
Route::post('/stock/integration/appliquer', [StockIntegrationController::class, 'apply'])->middleware('throttle:10,1')->name('stock_integration.apply');
Route::post('/stock/integration/{id}/annuler', [StockIntegrationController::class, 'cancel'])->whereNumber('id')->middleware('throttle:10,1')->name('stock_integration.cancel');





    Route::get('/tecdoc', function () {
        $reference="";
        $response = Http::withHeaders([
            'X-Api-Key' => '2BeBXg6LDMZPdqWdaoq9CP19qGL6bTDHB9qBJEu6K264jC2Yv8wg'
        ])->post('https://webservice.tecalliance.services/pegasus-3-0/services/TecdocToCatDLB.jsonEndpoint', [
            "getLinkageTargets" => [
                "provider" => env('TECDOC_PROVIDER_ID'),
                "linkageTargetCountry" => "TN", 
                "lang" => "fr",
                "linkageTargetType" => "P", 
                "perPage" => 0,
                "page" => 1,
                "includeMfrFacets" => true
            ]
        ]);
        // Décoder la réponse JSON
        $data = $response->json();
    
        // Vérifier si les marques existent et extraire les marques
        if (isset($data['mfrFacets']['counts'])) {
            $brands = $data['mfrFacets']['counts']; // Liste des marques
        } else {
            $brands = []; // Si pas de marques disponibles
        }
        return view('tecdoc',compact('reference','brands'));
    });

    Route::get('/searchtecdoc', [TecdocController::class, 'search'])->name('tecdoc.search');
    Route::get('/search2', [TecdocController::class, 'search2'])->name('tecdoc.search2');
    Route::get('/vehicle/{vin}', [TecDocController::class, 'getVehicleByVin']);
    Route::get('/get-article/{articleNumber}', [TecDocController::class,'getArticle']);


Route::get('/contact', [SupportController::class, 'index'])->name('contact');
Route::post('/contact', [SupportController::class, 'send'])->name('contact.send');
// Back-office (admin)
Route::get('/tickets', [SupportController::class, 'list'])->name('tickets.list');
Route::put('/tickets/{id}/status', [SupportController::class, 'updateStatus'])->name('tickets.updateStatus');



    Route::post('/clients/create', [AdminController::class, 'create'])->name('clients.create');


Route::post('/panier/ajouter', [PanierController::class, 'ajouterAuPanier'])->name('panier.ajouter');
Route::get('/panier/lister', [PanierController::class, 'listerPanier'])->name('panier.lister');
Route::post('/panier/supprimer', [PanierController::class, 'supprimerDuPanier'])->name('panier.supprimer');
Route::post('/panier/vider', [PanierController::class, 'vider'])->name('panier.vider');
Route::post('/panier/valider', [PanierController::class, 'validerPanier'])->name('panier.valider');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{numCommande}', [OrderController::class, 'show'])->name('orders.show');

Route::get('/facturer/{numCommande}', [OrderController::class, 'facturer'])->name('facturer');

Route::get('/createdevis', [PanierController::class, 'createdevis'])->name('createdevis');
Route::get('/createbrouillon', [PanierController::class, 'createbrouillon'])->name('createbrouillon');
Route::get('/createdemain', [PanierController::class, 'createdemain'])->name('createdemain');

Route::post('/create-credit-memo', [InvoiceController::class, 'createCreditMemo'])->name('create.credit.memo');
Route::post('/invoices/creditmemo-total', [InvoiceController::class, 'createTotalCreditMemo'])->name('invoices.creditmemo.total');



Route::get('/listdevis', [DevisController::class, 'index'])->name('listdevis');
Route::get('/listbrouillon', [DevisController::class, 'indexbrouillon'])->name('listbrouillon');

Route::get('/devis/{id}', [DevisController::class, 'show'])->name('devis.show');
Route::get('/brouillon/{id}', [DevisController::class, 'showbrouillon'])->name('brouillon.show');

Route::get('/devis/{id}/pdf', [DevisController::class, 'exportPdf'])->name('devis.exportPdf');
Route::get('/devis/{id}/load-panier', [DevisController::class, 'loadPanier'])->name('devis.loadPanier');
Route::get('/items/history', [ItemController::class, 'history']);
Route::get('/devissansref/{id}/pdf', [DevisController::class, 'exportPdfsansref'])->name('devis.exportPdfsansref');
Route::get('/devissansremise/{id}/pdf', [DevisController::class, 'exportPdfsansremise'])->name('devis.exportPdfsansremise');
Route::get('/devissans2/{id}/pdf', [DevisController::class, 'exportPdfsans2'])->name('devis.exportPdfsans2');


Route::get('/orders/{NumBL}/{orderNo}/{CustomerNo}/export-pdf/{DateBL}', [OrderController::class, 'exportPdf'])
     ->name('orders.exportPdf');

Route::get('/orderssansref/{NumBL}/{orderNo}/{CustomerNo}/export-pdf/{DateBL}', [OrderController::class, 'exportPdfsansref'])
     ->name('orders.exportPdfsansref');

     Route::get('/orderssansremise/{NumBL}/{orderNo}/{CustomerNo}/export-pdf/{DateBL}', [OrderController::class, 'exportPdfsansremise'])
     ->name('orders.exportPdfsansremise');

     Route::get('/orderssans2/{NumBL}/{orderNo}/{CustomerNo}/export-pdf/{DateBL}', [OrderController::class, 'exportPdfsans2'])
     ->name('orders.exportPdfsans2');

Route::get('/invoices_old', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices_old/{NumFacture}', [InvoiceController::class, 'show'])->name('invoices.show');


Route::post('/modify-password', [AuthController::class, 'modifyPassword'])->name('modify.password');

Route::get('/passwordform', function () {
    return view('modifypassword');
})->name('password.form');







Route::get('/force-new-password', [AuthController::class, 'showForceNewPasswordForm'])->name('force.new.password');
Route::post('/force-new-password', [AuthController::class, 'forceNewPassword'])->name('force.new.password.submit');
Route::get('/invoices/{NumFacture}/export-pdf/{DateFacture}/{CodeClient}', [InvoiceController::class, 'exportPdfsansref'])
     ->name('invoices.exportPdfsansref');

     Route::get('/invoicessansref/{NumFacture}/export-pdf/{DateFacture}/{CodeClient}', [InvoiceController::class, 'exportPdf'])
     ->name('invoices.exportPdf');

     Route::get('/invoicesduplic/{NumFacture}/export-pdf/{DateFacture}/{CodeClient}', [InvoiceController::class, 'exportPdfduplic'])
     ->name('invoices.exportPdfduplic');


// Route::get('/avoirs', [AvoirController::class, 'index'])->name('avoirs.index');
// Route::get('/avoirs/{NumAvoir}', [AvoirController::class, 'show'])->name('avoirs.show');
// Route::get('/avoirs/{NumAvoir}/export-pdf/{DateFacture}/{CustomerNo}', [AvoirController::class, 'exportCreditNotePdf'])->name('avoirs.export_pdf');


Route::get('/arrivage', [AdminController::class, 'arrivage'])->name('arrivage');





Route::get('/Brands', [TecdocController::class, 'getBrands'])->name('getBrands');

Route::get('/Models', [TecdocController::class, 'getModels'])->name('getModels');

Route::get('/Engines', [TecdocController::class, 'getEngines'])->name('getEngines');

Route::get('/Categories', [TecdocController::class, 'getCategories'])->name('getCategories');

Route::get('/getparts', [TecdocController::class, 'getparts'])->name('getparts');
Route::get('/persoget', [TecdocController::class, 'persoget'])->name('persoget');

// rechercher les vehicules d un client
Route::get('/customers/{id}/vehicles', [CustomerController::class, 'getVehicles'])->name('customer.vehicles');




Route::post('/cataloguesearch', [ItemController::class, 'cataloguesearch'])->name('cataloguesearch');
Route::get('/lastarrivage/{id}', [AdminController::class, 'showArrivage'])->name('lastarrivage');







    // Liste des utilisateurs
    Route::get('/users', [AuthController::class, 'index'])->name('users.index');

    // Création utilisateur
  Route::post('/users', [AuthController::class, 'store'])->name('users.store');

    // Mise à jour utilisateur (modification)
    Route::post('/users/{user}', [AuthController::class, 'update'])->name('users.update');

    // Suppression utilisateur
    Route::delete('/users/{user}', [AuthController::class, 'destroy'])->name('users.destroy');









        Route::get('/articles/import', [ArticleImportController::class, 'showForm'])->name('articles.import.form');
    Route::get('/articles/import/template', [ArticleImportController::class, 'downloadTemplate'])->name('articles.import.template');
    Route::post('/articles/import', [ArticleImportController::class, 'import'])->name('articles.import');
Route::post('/articles/preview', [ArticleImportController::class, 'preview'])->name('articles.import.preview');











// test tournee
 // Chauffeurs disponibles (pour le select du modal)
    Route::get('/tournee/chauffeurs', [TourneeLineController::class, 'chauffeurs'])
        ->name('tournee.chauffeurs');
 
    // Lignes de tournée d'une facture (pour afficher les statuts)
    Route::get('/tournee/lines/{invoiceId}', [TourneeLineController::class, 'linesForInvoice'])
        ->name('tournee.lines');
 
    // Ajouter une ligne
    Route::post('/tournee/lines', [TourneeLineController::class, 'store'])
        ->name('tournee.store');
 
    // Supprimer une ligne
    Route::delete('/tournee/lines/{id}', [TourneeLineController::class, 'destroy'])
        ->name('tournee.destroy');
 
    // Synchroniser les fournisseurs vers le hub (appel admin)
    Route::post('/tournee/sync-fournisseurs', [TourneeLineController::class, 'syncFournisseurs'])
        ->name('tournee.sync.fournisseurs');
 


Route::get('/tournee/parametres', [TourneeLineController::class, 'getParametres'])->name('tournee.parametres');

    
    // Autres routes protégées...
});



// tournee
// Route API sans auth (protégée par X-API-KEY)
// Le hub tournée appelle cette route pour mettre à jour les barcodes
Route::post('/api/articles/update-barcode', [TourneeLineController::class, 'updateBarcode'])
    ->name('articles.update.barcode');





// Routes pour les administrateurs
Route::get('/', [AuthController::class, 'loginFormAdmin'])->name('login.form.admin');
Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('login.admin');
Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard')->middleware('auth');
Route::post('/admin/logout', [AuthController::class, 'logoutAdmin'])->name('logout.admin');
Route::get('/dashboard/late-deliveries', [AuthController::class, 'lateDeliveries'])->name('dashboard.late-deliveries');


Route::get('/csrf-refresh', [AuthController::class, 'csrfRefresh'])->name('csrf.refresh');


Route::get('/analytics/export', [AnalyticsExportController::class, 'export'])->name('analytics.export');



Route::get('/admin/golda', [GoldaController::class, 'index'])->name('admin.golda.index');
Route::post('/admin/golda/sync', [GoldaController::class, 'syncMarques'])->name('admin.golda.sync');
Route::post('/admin/golda/settings', [GoldaController::class, 'saveSettings'])->name('admin.golda.settings');
Route::post('/admin/golda/run', [GoldaController::class, 'runImport'])->name('admin.golda.run');









// tv client
Route::get('/tvclient', [DeliveryNotesController::class, 'tvClient'])->name('tvclient');
Route::get('/tvclient/data', [DeliveryNotesController::class, 'tvClientData'])->name('tvclient.data');



// ── PORTAIL B2B : à placer dans routes/web.php, EN DEHORS du groupe « auth » de l'ERP ──
// + en haut de web.php :
//   use App\Http\Controllers\Portal\PortalAuthController;
//   use App\Http\Controllers\Portal\PortalCatalogController;
//   use App\Http\Controllers\Portal\PortalCartController;
//   use App\Http\Controllers\Portal\PortalOrderController;
//   use App\Http\Controllers\Portal\PortalAccountController;
//   use App\Http\Controllers\Portal\PortalQuoteController;
//   use App\Http\Middleware\PortalAuth;
//   use App\Http\Middleware\PortalHeaders;
//
// Avec PORTAL_DOMAIN défini (.env) : le portail vit UNIQUEMENT sur ce sous-domaine, à la racine
//   (https://b2b.votre-domaine.com/connexion, /catalogue…) et n'existe pas sur le domaine de l'ERP.
// Sans PORTAL_DOMAIN (développement local) : il est servi sous /portail.














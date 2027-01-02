<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F295 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l8 = ($__bloodpdfEngineG0 - 3216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F292::run(($l8 + 128) & 0xFFFFFFFF);
if (((((F296::run($l1)) & 1) === 0))) { goto B6; }
namespace\__storeI64($l8 + 3208, $l7);
namespace\__storeI64($l8 + 56, (namespace\__loadI64($l1 + 192)));
namespace\__storeI64($l8 + 64, (namespace\__loadI64($l1 + 200)));
$l7 = (namespace\__loadI64($l1 + 208));
namespace\__storeI64($l8 + 72, $l7);
if ((($l7 > 0))) { goto B19; }
if ((($l7 !== -5764607523034234880))) { goto B18; }
B19:
namespace\f115(($l8 + 56) & 0xFFFFFFFF);
B18:
$l9 = ($l8 + 3032) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 3048)) < 1))) { goto B28; }
namespace\f64($l9);
B28:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l8 + 72)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l8 + 64)));
namespace\__storeI64($l9, (namespace\__loadI64($l8 + 56)));
namespace\__storeI64($l8 + 32, (namespace\__loadI64($l1 + 216)));
namespace\__storeI64($l8 + 40, (namespace\__loadI64($l1 + 224)));
$l7 = (namespace\__loadI64($l1 + 232));
namespace\__storeI64($l8 + 48, $l7);
if ((($l7 > 0))) { goto B48; }
if ((($l7 !== -5764607523034234880))) { goto B47; }
B48:
namespace\f115(($l8 + 32) & 0xFFFFFFFF);
B47:
$l1 = ($l8 + 3056) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 3072)) < 1))) { goto B57; }
namespace\f64($l1);
B57:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l8 + 48)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l8 + 40)));
namespace\__storeI64($l1, (namespace\__loadI64($l8 + 32)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 8)));
$l7 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l8 + 24, $l7);
if ((($l7 > 0))) { goto B77; }
if ((($l7 !== -5764607523034234880))) { goto B76; }
B77:
namespace\f115(($l8 + 8) & 0xFFFFFFFF);
B76:
$l1 = ($l8 + 3080) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 3096)) < 1))) { goto B86; }
namespace\f64($l1);
B86:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l1, (namespace\__loadI64($l8 + 8)));
F297::run(($l8 + 128) & 0xFFFFFFFF, $l3, $l4, 1, $l6);
namespace\__zero24($l8 + 104);
namespace\__storeI64($l8 + 80, 0);
namespace\__storeI64($l8 + 88, 0);
namespace\__storeI64($l8 + 96, 0);
F298::run(($l8 + 128) & 0xFFFFFFFF, 0, $l4, $l5, 0, ($l8 + 104) & 0xFFFFFFFF, ($l8 + 80) & 0xFFFFFFFF, $l6);
$t32 = namespace\__loadI32($l8 + 80);
$t33 = namespace\__loadI64($l8 + 88);
$t34 = namespace\__loadI64($l8 + 96);
F299::run($t32, $t33, $t34);
$t35 = namespace\__loadI32($l8 + 104);
$t36 = namespace\__loadI64($l8 + 112);
$t37 = namespace\__loadI64($l8 + 120);
F300::run($t35, $t36, $t37);
B6:
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 128) & 0xFFFFFFFF, 3088);
$__bloodpdfEngineG0 = ($l8 + 3216) & 0xFFFFFFFF;
}
}

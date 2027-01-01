<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F345 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l7 = ($__bloodpdfEngineG0 - 2176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F309::run(($l7 + 120) & 0xFFFFFFFF);
if (((((F346::run($l1)) & 1) === 0))) { goto B7; }
$l8 = (namespace\__loadI64($l1 + 184));
namespace\__storeI64($l7 + 64, $l8);
namespace\__storeI64($l7 + 56, (namespace\__loadI64($l1 + 176)));
namespace\__storeI64($l7 + 48, (namespace\__loadI64($l1 + 168)));
if ((($l8 > 0))) { goto B19; }
if ((($l8 !== -5764607523034234880))) { goto B18; }
B19:
namespace\f73(($l7 + 48) & 0xFFFFFFFF);
B18:
$l9 = ($l7 + 2000) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 2016)) < 1))) { goto B28; }
namespace\f64($l9);
B28:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l7 + 64)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l7 + 56)));
namespace\__storeI64($l9, (namespace\__loadI64($l7 + 48)));
namespace\__storeI64($l7 + 24, (namespace\__loadI64($l1 + 192)));
namespace\__storeI64($l7 + 32, (namespace\__loadI64($l1 + 200)));
$l8 = (namespace\__loadI64($l1 + 208));
namespace\__storeI64($l7 + 40, $l8);
if ((($l8 > 0))) { goto B48; }
if ((($l8 !== -5764607523034234880))) { goto B47; }
B48:
namespace\f73(($l7 + 24) & 0xFFFFFFFF);
B47:
$l1 = ($l7 + 2024) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 2040)) < 1))) { goto B57; }
namespace\f64($l1);
B57:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 24)));
namespace\__storeI64($l7, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l2 + 8)));
$l8 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l7 + 16, $l8);
if ((($l8 > 0))) { goto B77; }
if ((($l8 !== -5764607523034234880))) { goto B76; }
B77:
namespace\f73($l7);
B76:
$l1 = ($l7 + 2048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 2064)) < 1))) { goto B86; }
namespace\f64($l1);
B86:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l7)));
F347::run(($l7 + 120) & 0xFFFFFFFF, $l3, $l4, 1, $l6);
namespace\__zero24($l7 + 96);
namespace\__storeI64($l7 + 72, 0);
namespace\__storeI64($l7 + 80, 0);
namespace\__storeI64($l7 + 88, 0);
F312::run(($l7 + 120) & 0xFFFFFFFF, 0, $l4, $l5, 0, ($l7 + 96) & 0xFFFFFFFF, ($l7 + 72) & 0xFFFFFFFF, $l6);
$t32 = namespace\__loadI32($l7 + 72);
$t33 = namespace\__loadI64($l7 + 80);
$t34 = namespace\__loadI64($l7 + 88);
F348::run($t32, $t33, $t34);
$t35 = namespace\__loadI32($l7 + 96);
$t36 = namespace\__loadI64($l7 + 104);
$t37 = namespace\__loadI64($l7 + 112);
F349::run($t35, $t36, $t37);
B7:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 120) & 0xFFFFFFFF, 2056);
$__bloodpdfEngineG0 = ($l7 + 2176) & 0xFFFFFFFF;
}
}

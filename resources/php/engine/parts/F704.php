<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F704 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 2048) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 3088));
if ((($l3 === 0))) { goto B11; }
$l4 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) === 0))) { goto B19; }
$l5 = 0;
goto B18;
B19:
namespace\__store24($l2 + 2024, 0, $l3, $l4);
F767::run(($l2 + 2024) & 0xFFFFFFFF, $l3, $l3, 3594784031);
$l4 = (namespace\__loadI32($l2 + 2024));
$l3 = (namespace\__loadI64($l2 + 2032));
$l6 = (namespace\__loadI64($l2 + 2040));
namespace\__store24($l0 + 3080, $l6, $l3, $l4);
$l5 = (int)(($l6 === 0));
B18:
$l7 = (namespace\__loadI328U($l4));
namespace\__storeI328($l4, 0);
if ((($l7 === 0))) { goto B11; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 1032) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 992);
$l6 = (namespace\__loadI64($l1));
namespace\__storeI64($l1, 0);
$l8 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l1 + 8, 0);
$l9 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l2 + 1944, $l9);
namespace\__storeI64($l2 + 1936, $l8);
namespace\__storeI64($l2 + 1928, $l6);
namespace\__storeI64($l2 + 1008, (namespace\__loadI64($l4 + 904)));
namespace\__storeI64($l2 + 1016, (namespace\__loadI64($l4 + 912)));
namespace\__storeI64($l2 + 1024, (namespace\__loadI64($l4 + 920)));
$t16 = namespace\__loadI32($l1);
$t17 = namespace\__loadI64($l1 + 8);
$t18 = namespace\__loadI64($l1 + 16);
F418::run($t16, $t17, $t18);
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 1024)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 1016)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 1008)));
namespace\__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 1032) & 0xFFFFFFFF, 992);
if ((($l3 === 0))) { goto B10; }
if ((($l5 === 0))) { goto B80; }
namespace\__store24($l2 + 2024, 0, $l3, $l4);
F767::run(($l2 + 2024) & 0xFFFFFFFF, $l3, $l3, 3594784031);
$l4 = (namespace\__loadI32($l2 + 2024));
$l3 = (namespace\__loadI64($l2 + 2032));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l2 + 2040)), $l3, $l4);
B80:
if ((((namespace\__loadI328U($l4)) !== 1))) { goto B98; }
F1689::run($l4);
B98:
namespace\__storeI328($l4, 1);
namespace\__copy($__bloodpdfEngineM, ($l4 + 1) & 0xFFFFFFFF, ($l2 + 9) & 0xFFFFFFFF, 999);
B11:
$__bloodpdfEngineG0 = ($l2 + 2048) & 0xFFFFFFFF;
return;
B10:
namespace\f48(1797392015, 24);
namespace\__trap();
}
}

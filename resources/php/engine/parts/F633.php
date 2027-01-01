<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F633 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 2000) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 2864));
if ((($l3 === 0))) { goto B11; }
$l4 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64($l0 + 2872)) === 0))) { goto B19; }
$l5 = 0;
goto B18;
B19:
namespace\__store24($l2 + 1976, 0, $l3, $l4);
F749::run(($l2 + 1976) & 0xFFFFFFFF, $l3, $l3, 3594784031);
$l4 = (namespace\__loadI32($l2 + 1976));
$l3 = (namespace\__loadI64($l2 + 1984));
$l6 = (namespace\__loadI64($l2 + 1992));
namespace\__store24($l0 + 2856, $l6, $l3, $l4);
$l5 = (int)(($l6 === 0));
B18:
$l7 = (namespace\__loadI328U($l4));
namespace\__storeI328($l4, 0);
if ((($l7 === 0))) { goto B11; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 1008) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 968);
$l6 = (namespace\__loadI64($l1));
namespace\__storeI64($l1, 0);
$l8 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l1 + 8, 0);
$l9 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l2 + 1896, $l9);
namespace\__storeI64($l2 + 1888, $l8);
namespace\__storeI64($l2 + 1880, $l6);
namespace\__storeI64($l2 + 984, (namespace\__loadI64($l4 + 880)));
namespace\__storeI64($l2 + 992, (namespace\__loadI64($l4 + 888)));
namespace\__storeI64($l2 + 1000, (namespace\__loadI64($l4 + 896)));
$t16 = namespace\__loadI32($l1);
$t17 = namespace\__loadI64($l1 + 8);
$t18 = namespace\__loadI64($l1 + 16);
F1635::run($t16, $t17, $t18);
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 1000)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 992)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 984)));
namespace\__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 1008) & 0xFFFFFFFF, 968);
if ((($l3 === 0))) { goto B10; }
if ((($l5 === 0))) { goto B80; }
namespace\__store24($l2 + 1976, 0, $l3, $l4);
F749::run(($l2 + 1976) & 0xFFFFFFFF, $l3, $l3, 3594784031);
$l4 = (namespace\__loadI32($l2 + 1976));
$l3 = (namespace\__loadI64($l2 + 1984));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l2 + 1992)), $l3, $l4);
B80:
if ((((namespace\__loadI328U($l4)) !== 1))) { goto B98; }
F1617::run($l4);
B98:
namespace\__storeI328($l4, 1);
namespace\__copy($__bloodpdfEngineM, ($l4 + 1) & 0xFFFFFFFF, ($l2 + 9) & 0xFFFFFFFF, 975);
B11:
$__bloodpdfEngineG0 = ($l2 + 2000) & 0xFFFFFFFF;
return;
B10:
namespace\f48(1797392015, 24);
namespace\__trap();
}
}

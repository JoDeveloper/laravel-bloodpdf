<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2226 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 80);
namespace\__storeI64($l5 + 72, 0);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l4 + 16));
$t1 = namespace\__loadI64($l4 + 8);
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t1) === 0))) { goto B14; }
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l4)));
$l7 = (namespace\__loadI64($l0 + 24));
if ((($l7 > 0))) { goto B27; }
if ((($l7 !== -5764607523034234880))) { goto B26; }
B27:
namespace\f73($l6);
B26:
namespace\__storeI328($l0, 1);
goto B13;
B14:
F720::run(($l5 + 152) & 0xFFFFFFFF, $l1, $l2, 1233552);
if ((((namespace\__loadI328U($l5 + 152)) === 0))) { goto B43; }
namespace\__storeI64($l5 + 200, (namespace\__loadI64($l5 + 176)));
namespace\__storeI64($l5 + 192, (namespace\__loadI64($l5 + 168)));
namespace\__storeI64($l5 + 184, (namespace\__loadI64($l5 + 160)));
namespace\f65(($l5 + 48) & 0xFFFFFFFF, ($l5 + 184) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 64));
namespace\__storeI64($l5 + 144, $l7);
$l8 = (namespace\__loadI64($l5 + 56));
namespace\__storeI64($l5 + 136, $l8);
namespace\__storeI64($l5 + 128, (namespace\__loadI64($l5 + 48)));
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l8;
if ((($l7 >= 1))) { goto B42; }
goto B41;
B43:
if (((($l3 & 1) === 0))) { goto B67; }
$l6 = 4294967295;
$l7 = (namespace\__loadI64($l1 + 152));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B71; }
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B71:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l6;
if ((($l4 === 4294967295))) { goto B67; }
if (((((F528::run($l1, $l4, 1248320)) & 1) === 0))) { goto B85; }
F873::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l4);
namespace\__storeI32($l5 + 108, 0);
$l7 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 120, $l7);
namespace\__storeI64($l5 + 112, (namespace\__loadI64($l5 + 32)));
namespace\__storeI32($l5 + 104, (namespace\__loadI32($l5 + 24)));
namespace\f65($l5, ($l5 + 104) & 0xFFFFFFFF);
$l4 = (namespace\__loadI32($l5));
$l6 = (namespace\__loadI32($l5 + 4));
$l8 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l0 + 16, $l8);
namespace\__storeI32($l0 + 12, $l6);
namespace\__storeI32($l0 + 8, $l4);
if ((($l7 < 1))) { goto B110; }
namespace\f64(($l5 + 104) & 0xFFFFFFFF);
B110:
namespace\__storeI328($l0, 1);
goto B13;
B85:
$l6 = 4294967295;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { continue 1; }
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 144)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B67:
F720::run(($l5 + 72) & 0xFFFFFFFF, $l1, $l2, 1248320);
if (((namespace\__loadI328U($l5 + 72)))) { goto B129; }
$l7 = 0;
$l4 = 0;
$l6 = 1098060;
$l8 = 0;
goto B128;
B129:
$l8 = (namespace\__loadI64($l5 + 96));
$l7 = (namespace\__loadI64($l5 + 88));
$l4 = (namespace\__loadI32($l5 + 84));
$l6 = (namespace\__loadI32($l5 + 80));
B128:
namespace\__storeI64($l0 + 24, $l8);
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI32($l0 + 12, $l4);
namespace\__storeI32($l0 + 8, $l6);
namespace\__storeI328($l0, 1);
goto B13;
B42:
namespace\f64(($l5 + 128) & 0xFFFFFFFF);
B41:
if (((((int)(($l8 === 0))) === 0))) { goto B157; }
if ((((namespace\__loadI64($l5 + 200)) < 1))) { goto B160; }
namespace\f64(($l5 + 184) & 0xFFFFFFFF);
B160:
namespace\__storeI328($l0, 0);
goto B13;
B157:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l5 + 200)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l5 + 192)));
namespace\__storeI64($l6, (namespace\__loadI64($l5 + 184)));
namespace\__storeI328($l0, 1);
B13:
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}

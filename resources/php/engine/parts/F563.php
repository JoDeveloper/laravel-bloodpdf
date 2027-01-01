<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F563 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 8));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B12; }
$l5 = (namespace\__loadI64($l2 + 16));
$t3 = namespace\__loadI64($l2 + 8);
$l6 = ((namespace\__loadI32($l0)) + (namespace\__mul32((($l1 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t5 = namespace\__loadI64($l6 + 16);
$t6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t3;
$l5 = $t5;
$t7 = namespace\__loadI64($l6 + 8);
if ((!namespace\__ltu64(((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t7), $t6))) { goto B11; }
B12:
namespace\f65(($l3 + 56) & 0xFFFFFFFF, $l2);
$l7 = (namespace\__loadI64($l3 + 72));
namespace\__storeI64($l3 + 168, $l7);
$l5 = (namespace\__loadI64($l3 + 64));
namespace\__storeI64($l3 + 160, $l5);
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l3 + 56)));
$l5 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l5;
if (((((int)(($l5 === 0))) === 0))) { goto B39; }
if ((($l7 < 1))) { goto B11; }
goto B38;
B39:
if (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B47; }
$l7 = (namespace\__loadI64($l0 + 16));
if (((($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B50; }
$t17 = namespace\__loadI6432U($l0);
$l8 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l9 = $l7 << (1 & 63);
namespace\f78(($l3 + 32) & 0xFFFFFFFF, $t17, $l4, $l7, 48, ((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l9, 0, 1164100693);
$l7 = (namespace\__loadI64($l3 + 32));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 48)));
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l7);
B50:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B47; }
$l2 = (namespace\f74($l0, 48, 2047026429));
namespace\__storeI64($l2 + 4, 0);
namespace\__storeI32($l2, 1098060);
namespace\__storeI64($l2 + 12, 0);
namespace\__storeI32($l2 + 20, 0);
namespace\__storeI64($l2 + 28, 0);
namespace\__storeI32($l2 + 24, 1098060);
namespace\__storeI64($l2 + 36, 0);
namespace\__storeI32($l2 + 44, 0);
$l4 = (namespace\__loadI64($l0 + 8));
continue 1;
}
B47:
$l6 = ((namespace\__loadI32($l0)) + (namespace\__mul32((($l1 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF)));
$t25 = namespace\__loadI64((($l6 + 32) & 0xFFFFFFFF));
if ((!namespace\__ltu64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t25), $l5))) { goto B85; }
$l1 = (namespace\__loadI64($l3 + 168));
namespace\__storeI64($l3 + 120, $l1);
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 160)));
namespace\__storeI64($l3 + 104, (namespace\__loadI64($l3 + 152)));
if ((($l1 > 0))) { goto B101; }
if ((($l1 !== -5764607523034234880))) { goto B100; }
B101:
namespace\f73(($l3 + 104) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF)));
B100:
$l2 = ($l6 + 24) & 0xFFFFFFFF;
if ((($l4 < 1))) { goto B112; }
namespace\f64($l2);
B112:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l3 + 120)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l3 + 112)));
namespace\__storeI64($l2, (namespace\__loadI64($l3 + 104)));
B85:
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B128; }
$t38 = namespace\__loadI32($l3 + 152);
$l10 = (((namespace\__loadI64($l3 + 168)) < -6917529027641081856)) ? (($l3 + 152) & 0xFFFFFFFF) : $t38;
$l2 = ($l10 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l4))) { goto B138; }
$l4 = $l5;
goto B127;
B138:
$l0 = ((namespace\__loadI328U($l2)) + 4294967287) & 0xFFFFFFFF;
if ((($l0 > 23))) { goto B127; }
if ((((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 8388627) === 0))) { goto B127; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B128:
if ((((namespace\__loadI64($l3 + 168)) >= 1))) { goto B38; }
goto B11;
B127:
$l7 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l4;
$l2 = ($l10 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l1))) { goto B166; }
$l1 = $l7;
goto B163;
B166:
$l0 = ((namespace\__loadI328U($l2)) + 4294967287) & 0xFFFFFFFF;
if ((($l0 > 23))) { goto B172; }
if ((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 8388627)) { goto B163; }
B172:
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
continue 1;
}
B163:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { continue 1; }
$l7 = (namespace\__loadI64($l6 + 16));
$t52 = namespace\__loadI64($l6 + 8);
if ((!namespace\__ltu64(((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t52), ((\is_int($v64 = $l1 - $l4) ? $v64 : namespace\__sub64($l1, $l4)))))) { continue 1; }
namespace\f564(($l3 + 8) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l4, $l1, 0, 2047026429);
$l7 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 128, $l7);
$l4 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 144, $l4);
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 136, $l8);
namespace\__storeI64($l3 + 96, $l4);
namespace\__storeI64($l3 + 80, $l7);
namespace\__storeI64($l3 + 88, $l8);
if ((($l4 > 0))) { goto B206; }
if ((($l4 !== -5764607523034234880))) { goto B205; }
B206:
namespace\f73(($l3 + 80) & 0xFFFFFFFF);
B205:
if ((($l4 < 1))) { goto B214; }
namespace\f64(($l3 + 128) & 0xFFFFFFFF);
B214:
if ((((namespace\__loadI64($l6 + 16)) < 1))) { goto B219; }
namespace\f64($l6);
B219:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l3 + 88)));
namespace\__storeI64($l6, (namespace\__loadI64($l3 + 80)));
continue 1;
}
B38:
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1577 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $t1;
$l10 = ($l9 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l1);
$l11 = ($l8) ? $l1 : $t2;
$l12 = 0;
$l13 = (namespace\__loadI64($l0 + 8));
$l7 = $l13;
$l14 = (namespace\__loadI32($l0));
$l8 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B23; }
$l15 = (namespace\__loadI64((($l8 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l8 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l15 < -6917529027641081856));
if ((((($l16) ? (((($l15 >> 56) & 255)) & 31) : $t7) !== $l9))) { goto B29; }
if ((($l9 === 0))) { goto B28; }
$t10 = namespace\__loadI32($l8);
if ((((namespace\f21(($l16) ? $l8 : $t10, $l11, $l10)) === 0))) { goto B28; }
B29:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 48) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 1;
B28:
break;
}
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B50; }
namespace\__store24($l6 + 56, 0, $l13, $l14);
F2007::run(($l6 + 56) & 0xFFFFFFFF, $l13, $l13);
$l14 = (namespace\__loadI32($l6 + 56));
$l7 = (namespace\__loadI64($l6 + 64));
namespace\__store24($l0, (namespace\__loadI64($l6 + 72)), $l7, $l14);
B50:
$l8 = ($l14 + ((($l12 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l8 + 24) & 0xFFFFFFFF;
$l16 = ($l8 + 40) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l16)) < 1))) { goto B71; }
namespace\f64($l12);
B71:
namespace\__storeI64($l16, $l5);
namespace\__storeI64((($l8 + 32) & 0xFFFFFFFF), $l4);
namespace\__storeI32((($l8 + 28) & 0xFFFFFFFF), $l3);
namespace\__storeI32($l12, $l2);
goto B22;
B23:
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l6 + 24, $l7);
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B92; }
if ((($l7 !== -5764607523034234880))) { goto B91; }
B92:
namespace\f73(($l6 + 8) & 0xFFFFFFFF);
B91:
namespace\__storeI64($l6 + 48, $l5);
namespace\__storeI64($l6 + 40, $l4);
namespace\__storeI32($l6 + 36, $l3);
namespace\__storeI32($l6 + 32, $l2);
$t25 = namespace\f74($l0, 48, 2648196095);
namespace\__copy($__bloodpdfEngineM, $t25, ($l6 + 8) & 0xFFFFFFFF, 48);
B22:
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}

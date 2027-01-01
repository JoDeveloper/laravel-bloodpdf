<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2238 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 712));
if ((($l4 === 0))) { goto B17; }
if (($l2 & 1)) { goto B22; }
namespace\__storeI328($l0, 0);
goto B10;
B22:
$t3 = namespace\__loadI64($l1 + 688);
$t4 = namespace\__loadI64($l1 + 672);
$t5 = (\is_int($v64 = $l4 + $t3) ? $v64 : namespace\__add64($l4, $t3));
$l4 = $t4;
$t6 = namespace\__loadI64($l1 + 664);
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t6;
$l5 = (namespace\__loadI64($l1 + 752));
$l6 = (\is_int($v64 = $l4 - $l5) ? $v64 : namespace\__sub64($l4, $l5));
namespace\f97(($l3 + 184) & 0xFFFFFFFF, namespace\__add64($t5, (((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6)));
$l7 = ($l1 + 656) & 0xFFFFFFFF;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B39; }
$l4 = (namespace\__loadI64($l1 + 672));
$t10 = namespace\__loadI64($l1 + 664);
$l8 = (int)(($l4 < -6917529027641081856));
$l5 = ($l8) ? (((($l4 >> 56) & 255)) & 31) : $t10;
$l4 = (namespace\__loadI64($l1 + 752));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$t13 = namespace\__loadI32($l1 + 656);
$l8 = ($l8) ? $l7 : $t13;
$l9 = ($l4 & 0xFFFFFFFF);
if ((($l5 === $l4))) { goto B54; }
$t15 = namespace\__loadI328S((($l8 + $l9) & 0xFFFFFFFF));
if (((($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= namespace\__s32(4294967231)))) { goto B13; }
B54:
namespace\f98(($l3 + 184) & 0xFFFFFFFF, ($l8 + $l9) & 0xFFFFFFFF, (\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4)));
B39:
if ((((namespace\__loadI64($l1 + 672)) < 1))) { goto B63; }
namespace\f64($l7);
B63:
namespace\__storeI64($l1 + 660, 0);
namespace\__storeI32($l1 + 656, 1097352);
namespace\__storeI64($l1 + 668, 0);
namespace\__storeI32($l1 + 676, 0);
$l4 = (namespace\__loadI64($l1 + 688));
if ((($l4 === 0))) { goto B73; }
$t21 = namespace\__loadI32($l1 + 680);
F212::run(($l3 + 184) & 0xFFFFFFFF, $t21, $l4);
if ((((namespace\__loadI64($l1 + 688)) === 0))) { goto B73; }
namespace\__storeI64($l1 + 688, 0);
B73:
$l7 = ($l1 + 704) & 0xFFFFFFFF;
$t24 = namespace\__loadI32($l1 + 704);
$l4 = (namespace\__loadI64($l1 + 712));
F212::run(($l3 + 184) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $t24, $l4);
if ((((namespace\__loadI64($l1 + 720)) === 0))) { goto B90; }
namespace\f85((namespace\__loadI6432U($l7)));
B90:
namespace\__zero24($l7);
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 184)));
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l3 + 192)));
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 200)));
F2239::run($l1, ($l3 + 56) & 0xFFFFFFFF);
goto B16;
B17:
if (((($l2 & 1) === 0))) { goto B15; }
B16:
$l5 = (namespace\__loadI64($l1 + 688));
if ((($l5 === 0))) { goto B15; }
$l4 = (namespace\__loadI64($l1 + 672));
$t36 = namespace\__loadI64($l1 + 664);
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t36;
$l6 = (namespace\__loadI64($l1 + 752));
$l10 = (\is_int($v64 = $l4 - $l6) ? $v64 : namespace\__sub64($l4, $l6));
namespace\f97(($l3 + 160) & 0xFFFFFFFF, namespace\__add64((((($l4 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10), $l5));
$l8 = ($l1 + 656) & 0xFFFFFFFF;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B125; }
$l4 = (namespace\__loadI64($l1 + 672));
$t40 = namespace\__loadI64($l1 + 664);
$l7 = (int)(($l4 < -6917529027641081856));
$l5 = ($l7) ? (((($l4 >> 56) & 255)) & 31) : $t40;
$l4 = (namespace\__loadI64($l1 + 752));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B12; }
$t43 = namespace\__loadI32($l1 + 656);
$l7 = ($l7) ? $l8 : $t43;
$l9 = ($l4 & 0xFFFFFFFF);
if ((($l5 === $l4))) { goto B140; }
$t45 = namespace\__loadI328S((($l7 + $l9) & 0xFFFFFFFF));
if (((($t45 >= 0x80000000 ? $t45 - 0x100000000 : $t45) <= namespace\__s32(4294967231)))) { goto B11; }
B140:
namespace\f98(($l3 + 160) & 0xFFFFFFFF, ($l7 + $l9) & 0xFFFFFFFF, (\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4)));
B125:
$t47 = namespace\__loadI32($l1 + 680);
$l4 = (namespace\__loadI64($l1 + 688));
F212::run(($l3 + 160) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $t47, $l4);
if ((((namespace\__loadI64($l1 + 688)) === 0))) { goto B153; }
namespace\__storeI64($l1 + 688, 0);
B153:
F264::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 24));
$l5 = (namespace\__loadI64($l3 + 16));
$l7 = (namespace\__loadI32($l3 + 8));
if ((((namespace\__loadI64($l1 + 672)) < 1))) { goto B166; }
namespace\f64($l8);
B166:
namespace\__storeI64($l1 + 752, 0);
namespace\__store24($l1 + 656, $l4, $l5, $l7);
B15:
$l6 = (namespace\__loadI64($l1 + 656));
$l5 = (namespace\__loadI64($l1 + 664));
namespace\__storeI64($l1 + 660, 0);
namespace\__storeI32($l1 + 656, 1097352);
$l4 = (namespace\__loadI64($l1 + 672));
namespace\__storeI64($l1 + 668, 0);
namespace\__storeI32($l1 + 676, 0);
namespace\__storeI64($l3 + 152, $l4);
namespace\__storeI64($l3 + 144, $l5);
namespace\__storeI64($l3 + 136, $l6);
F737::run(($l3 + 80) & 0xFFFFFFFF, $l1, ($l3 + 136) & 0xFFFFFFFF, $l2);
if ((!namespace\__ltu64((namespace\__loadI64($l1 + 752)), ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5)))) { goto B193; }
$l2 = ($l1 + 656) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 152)));
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l3 + 144)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l3 + 136)));
if ((((namespace\__loadI64($l1 + 672)) < 1))) { goto B204; }
namespace\f64($l2);
B204:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l2, (namespace\__loadI64($l3 + 32)));
goto B192;
B193:
if ((($l4 < 1))) { goto B218; }
namespace\f64(($l3 + 136) & 0xFFFFFFFF);
B218:
namespace\__storeI64($l1 + 752, 0);
B192:
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 80) & 0xFFFFFFFF, 56);
goto B10;
B14:
namespace\f48(2114635607, 45);
namespace\__trap();
B13:
namespace\f52(2114635607, 45);
namespace\__trap();
B12:
namespace\f48(2114635607, 125);
namespace\__trap();
B11:
namespace\f52(2114635607, 125);
namespace\__trap();
B10:
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
}
}

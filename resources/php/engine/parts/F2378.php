<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2378 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (F334::run($l2, $l3));
if (((($l5 & 255) !== 1))) { goto B14; }
$l6 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B13;
B14:
$l6 = 0;
$l7 = (namespace\__loadI64($l0 + 8));
if ((((65534 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B13; }
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l4 + 40, $l8);
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l3)));
if ((($l8 > 0))) { goto B35; }
if ((($l8 !== -5764607523034234880))) { goto B34; }
B35:
namespace\f115(($l4 + 24) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 40));
B34:
$l9 = (namespace\__loadI32($l4 + 24));
$l10 = 0;
$l11 = (namespace\__loadI64($l4 + 32));
$l3 = (int)(($l8 < -6917529027641081856));
$l5 = ($l3) ? (((($l8 >> 56) & 255)) & 31) : $l11;
if ((($l5 === 0))) { goto B48; }
$l12 = ($l3) ? (($l4 + 24) & 0xFFFFFFFF) : $l9;
$t13 = namespace\__loadI648U($l12);
$t14 = namespace\__loadI648U((($l12 + ((((($l5 >> 1) & 9223372036854775807)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = namespace\__loadI648U((((($l12 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l13 = namespace\__add64((namespace\__add64((namespace\__add64(((\is_int($v64 = $l5 * 67) ? $v64 : namespace\__mul64($l5, 67))), $t13)), ((\is_int($v64 = $t14 * 31) ? $v64 : namespace\__mul64($t14, 31))))), ((\is_int($v64 = $t15 * 7) ? $v64 : namespace\__mul64($t15, 7))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = $l13 & 255;
$l3 = ($l13 & 0xFFFFFFFF);
$l6 = (namespace\__loadI3216U((((($l3 << (1 & 31)) & 0xFFFFFFFF) + 1232488) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B48; }
$t18 = namespace\__loadI648U((($l3 + 1233000) & 0xFFFFFFFF));
if ((($l5 !== $t18))) { goto B68; }
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6))), 421))) { goto B72; }
if (((((F890::run(($l6 + 1076160) & 0xFFFFFFFF, $l5, $l12, $l5)) & 1) === 0))) { goto B68; }
$l10 = (namespace\__loadI32((((($l3 << (2 & 31)) & 0xFFFFFFFF) + 1231464) & 0xFFFFFFFF)));
goto B48;
B72:
namespace\f48(1121493290, 41);
namespace\__trap();
B68:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B48:
$l6 = ($l7 & 0xFFFFFFFF);
namespace\__storeI32((namespace\f69($l1, 4, 2425056533)), $l10);
$l5 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 16, $l5);
namespace\__storeI64($l4, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l4 + 32)));
if ((($l5 > 0))) { goto B100; }
if ((($l5 !== -5764607523034234880))) { goto B99; }
B100:
namespace\f115($l4);
B99:
$l3 = (namespace\f69($l0, 24, 2425056533));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l3, (namespace\__loadI64($l4)));
$t34 = namespace\__loadI32($l4 + 28);
F338::run($l2, $l9, $t34, $l11, $l8, $l6);
B13:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l6;
}
}

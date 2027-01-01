<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1001 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 6848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__fill($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, 0, 80);
$t0 = namespace\__loadI64($l0 + 264);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B36; }
$l6 = ((namespace\__loadI32($l0 + 256)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64((($l6 + 1336) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B40; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l8 = 4294967240;
$l6 = ($l6 + 1328) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if ((($l7 === 0))) { goto B40; }
$t6 = namespace\__loadI32($l6);
$l8 = ($l8 + 80) & 0xFFFFFFFF;
if (((namespace\f341(($t6 + $l8) & 0xFFFFFFFF, 1219064)) & 1)) { continue 1; }
break;
}
F497::run(($l5 + 3720) & 0xFFFFFFFF, $l0, $l1);
$l9 = (namespace\__loadI32($l5 + 5048));
namespace\__storeI64($l5 + 5048, 0);
$l10 = (namespace\__loadI64($l5 + 5056));
namespace\__storeI64($l5 + 5056, 0);
$l11 = (namespace\__loadI64($l5 + 5064));
namespace\__storeI64($l5 + 5064, 0);
$l12 = (int)(($l3 < (0.0)));
$l13 = $l4 & $l12;
$l14 = (($l5 + 3536) & 0xFFFFFFFF) | 2;
$l15 = (($l5 + 3536) & 0xFFFFFFFF) | 1;
$l1 = ($l5 + 3512) & 0xFFFFFFFF;
$l16 = ($l5 + 3480) & 0xFFFFFFFF;
$l17 = ($l5 + 3416) & 0xFFFFFFFF;
$l18 = \unpack('q', \pack('e', $l2))[1];
$l19 = \unpack('q', \pack('e', $l3))[1];
$l8 = ($l5 + 3664) & 0xFFFFFFFF;
$l20 = ($l5 + 5048) & 0xFFFFFFFF;
$l7 = $l10;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B92; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 3560) & 0xFFFFFFFF, $l6, 80);
if ((($l11 !== 0))) { goto B96; }
F929::run(($l5 + 3560) & 0xFFFFFFFF);
B96:
namespace\__copy($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, ($l5 + 3560) & 0xFFFFFFFF, 80);
if (((((namespace\f341($l8, 1219064)) & 1) === 0))) { goto B102; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 3160) & 0xFFFFFFFF, ($l5 + 3640) & 0xFFFFFFFF, 80);
namespace\__fill($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, 0, 80);
$t16 = namespace\f74($l20, 80, 3644408341);
namespace\__copy($__bloodpdfEngineM, $t16, ($l5 + 3160) & 0xFFFFFFFF, 80);
goto B87;
B102:
$l21 = (namespace\__loadI64($l5 + 3656));
namespace\__storeI64($l5 + 3552, $l21);
$l22 = (namespace\__loadI64($l5 + 3648));
namespace\__storeI64($l5 + 3544, $l22);
$l23 = (namespace\__loadI64($l5 + 3640));
namespace\__storeI64($l5 + 3536, $l23);
namespace\__storeI64($l5 + 3640, 0);
namespace\__storeI64($l5 + 3648, 0);
namespace\__storeI64($l5 + 3656, 0);
$l24 = ($l23 & 0xFFFFFFFF);
$l25 = (int)(($l21 < -6917529027641081856));
$l26 = ($l25) ? (($l5 + 3536) & 0xFFFFFFFF) : $l24;
$l23 = 1;
$l22 = ($l25) ? (((($l21 >> 56) & 255)) & 31) : $l22;
$l27 = (\is_int($v64 = $l22 + -6) ? $v64 : namespace\__add64($l22, -6));
if ((!((4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B130; }
if ((($l22 === 3))) { goto B129; }
goto B89;
B130:
$l22 = $l18;
$t22 = ($l27 & 0xFFFFFFFF);
if ($t22 === 0) { goto B141; } elseif ($t22 === 1) { goto B88; } elseif ($t22 === 2) { goto B88; } elseif ($t22 === 3) { goto B88; } elseif ($t22 === 4) { goto B140; } else { goto B141; }
B141:
$t23 = namespace\__loadI6432U((($l25) ? $l14 : (($l24 + 2) & 0xFFFFFFFF)));
$t24 = namespace\__loadI6432U($l26);
$l22 = ($t23 << (32 & 63)) | $t24;
if ((($l22 === 7885649516067843938))) { goto B145; }
if ((($l22 !== 8388068008381736296))) { goto B89; }
B145:
$l22 = $l19;
goto B91;
B140:
$l22 = $l18;
$l25 = (namespace\__loadI328U((($l25) ? $l15 : (($l24 + 1) & 0xFFFFFFFF))));
$t28 = ($l25 + 4294967191) & 0xFFFFFFFF;
if ($t28 === 0) { goto B158; } elseif ($t28 === 1) { goto B88; } elseif ($t28 === 2) { goto B88; } elseif ($t28 === 3) { goto B128; } else { goto B159; }
B159:
if ((($l25 !== 97))) { goto B89; }
$l25 = (namespace\f21($l26, 1051694, 10));
$l22 = ($l25) ? $l18 : $l19;
if ((($l25 === 0))) { goto B91; }
goto B88;
B158:
$l25 = (namespace\f21($l26, 1051705, 10));
$l22 = ($l25) ? $l18 : $l19;
if (($l25)) { goto B88; }
goto B91;
B129:
$t34 = namespace\__loadI648U((($l25) ? $l15 : (($l24 + 1) & 0xFFFFFFFF)));
$t35 = namespace\__loadI648U($l26);
$t36 = namespace\__loadI648U((($l25) ? $l14 : (($l24 + 2) & 0xFFFFFFFF)));
$l25 = (int)((((($t34 << (8 & 63)) | $t35) | ($t36 << (16 & 63))) !== 7368564));
$l22 = ($l25) ? $l18 : $l19;
if ((($l25 === 0))) { goto B91; }
goto B88;
B128:
$l25 = (namespace\f21($l26, 1052884, 10));
if ((((int)(($l25 === 0))) & $l13)) { goto B90; }
$l22 = \unpack('q', \pack('e', (($l4 & 1) ? (($l25) ? $l2 : $l3) : $l2)))[1];
goto B88;
B92:
$l7 = (namespace\__loadI64(0 + 1298456));
$l21 = $l7 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l21 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1)))) | ($l7 & -4294967296));
F931::run($l9, ($l9) ? ((($l11 === 0)) ? $l10 : 0) : $l10, $l11);
namespace\__storeI6432(0 + 1298456, $l7);
namespace\__copy($__bloodpdfEngineM, ($l5 + 32) & 0xFFFFFFFF, ($l5 + 3720) & 0xFFFFFFFF, 3128);
$l1 = (F139::run($l0, ($l5 + 32) & 0xFFFFFFFF));
goto B40;
B91:
if ((($l12 === 0))) { goto B88; }
B90:
$l23 = 0;
$l22 = 0;
goto B88;
B89:
$l22 = $l18;
B88:
namespace\f65(($l5 + 8) & 0xFFFFFFFF, $l8);
$l27 = (namespace\__loadI64($l5 + 24));
$l28 = (namespace\__loadI64($l5 + 16));
$l25 = (namespace\__loadI32($l5 + 12));
$l24 = (namespace\__loadI32($l5 + 8));
if ((((namespace\__loadI64($l5 + 3680)) < 1))) { goto B226; }
namespace\f64($l8);
B226:
namespace\__zero24($l8);
namespace\__storeI64($l5 + 3408, $l22);
namespace\__storeI64($l5 + 3400, $l23);
namespace\__storeI64($l5 + 3392, $l27);
namespace\__storeI64($l5 + 3384, $l28);
namespace\__storeI32($l5 + 3380, $l25);
namespace\__storeI32($l5 + 3376, $l24);
namespace\__storeI328($l5 + 3352, 0);
namespace\__storeI328($l5 + 3264, 0);
$l29 = (namespace\__loadF64($l0 + 3520));
$l30 = (namespace\__loadF64($l0 + 3528));
$l31 = (namespace\__loadF64($l5 + 3712));
$l32 = (namespace\__loadF64($l5 + 3704));
$l33 = (namespace\__loadF64($l5 + 6528));
$l34 = (namespace\__loadF64($l5 + 3688));
$l35 = (namespace\__loadF64($l5 + 3696));
namespace\__zero24($l17);
namespace\__storeI64($l16 + 8, 0);
namespace\__storeI64($l16, 0);
namespace\__storeI64($l1 + 13, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1, 0);
namespace\__storeF64($l5 + 3472, $l35);
namespace\__storeF64($l5 + 3464, $l30);
namespace\__storeF64($l5 + 3456, $l29);
namespace\__storeF64($l5 + 3448, $l34);
namespace\__storeF64($l5 + 3440, $l33);
namespace\__storeF64($l5 + 3496, $l32);
namespace\__storeF64($l5 + 3504, $l31);
F1002::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 3264) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l5 + 32)) !== 1))) { goto B274; }
$l29 = (namespace\__loadF64($l5 + 40));
$l22 = (namespace\__loadI64($l5 + 3392));
$l23 = (namespace\__loadI64($l5 + 3384));
$l27 = (namespace\__loadI64($l5 + 3432));
F1003::run(($l5 + 3264) & 0xFFFFFFFF);
if ((($l27 !== ((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l23)))) { goto B273; }
namespace\__storeI328($l5 + 3256, 1);
namespace\__storeI64($l5 + 3248, 0);
namespace\__storeF64($l5 + 3240, $l29);
F1004::run(($l5 + 3720) & 0xFFFFFFFF, ($l5 + 3536) & 0xFFFFFFFF, ($l5 + 3240) & 0xFFFFFFFF);
if ((($l21 < 1))) { goto B87; }
namespace\f64(($l5 + 3536) & 0xFFFFFFFF);
goto B87;
B274:
F1003::run(($l5 + 3264) & 0xFFFFFFFF);
if ((($l21 < 1))) { goto B87; }
namespace\f64(($l5 + 3536) & 0xFFFFFFFF);
goto B87;
B273:
if ((($l21 < 1))) { goto B87; }
namespace\f64(($l5 + 3536) & 0xFFFFFFFF);
B87:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 80) & 0xFFFFFFFF;
continue 1;
}
B40:
$__bloodpdfEngineG0 = ($l5 + 6848) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
B36:
namespace\f48(1822204170, 2);
namespace\__trap();
}
}

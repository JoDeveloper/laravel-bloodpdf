<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1004 {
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
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 6848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__fill($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, 0, 80);
$t0 = namespace\__loadI64($l0 + 736);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B37; }
$l6 = ((namespace\__loadI32($l0 + 728)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64((($l6 + 1336) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B41; }
$l8 = ($l0 + 472) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l9 = 4294967240;
$l6 = ($l6 + 1328) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if ((($l7 === 0))) { goto B41; }
$t6 = namespace\__loadI32($l6);
$l9 = ($l9 + 80) & 0xFFFFFFFF;
if (((namespace\f322(($t6 + $l9) & 0xFFFFFFFF, 1219504)) & 1)) { continue 1; }
break;
}
F544::run(($l5 + 3720) & 0xFFFFFFFF, $l8, $l1);
$l10 = (namespace\__loadI32($l5 + 5048));
namespace\__storeI64($l5 + 5048, 0);
$l11 = (namespace\__loadI64($l5 + 5056));
namespace\__storeI64($l5 + 5056, 0);
$l12 = (namespace\__loadI64($l5 + 5064));
namespace\__storeI64($l5 + 5064, 0);
$l13 = (int)(($l3 < (0.0)));
$l14 = $l4 & $l13;
$l15 = (($l5 + 3536) & 0xFFFFFFFF) | 2;
$l16 = (($l5 + 3536) & 0xFFFFFFFF) | 1;
$l1 = ($l5 + 3512) & 0xFFFFFFFF;
$l17 = ($l5 + 3480) & 0xFFFFFFFF;
$l18 = ($l5 + 3416) & 0xFFFFFFFF;
$l19 = \unpack('q', \pack('e', $l2))[1];
$l20 = \unpack('q', \pack('e', $l3))[1];
$l9 = ($l5 + 3664) & 0xFFFFFFFF;
$l21 = ($l5 + 5048) & 0xFFFFFFFF;
$l7 = $l11;
$l6 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B94; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 3560) & 0xFFFFFFFF, $l6, 80);
if ((($l12 !== 0))) { goto B98; }
F929::run(($l5 + 3560) & 0xFFFFFFFF);
B98:
namespace\__copy($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, ($l5 + 3560) & 0xFFFFFFFF, 80);
if (((((namespace\f322($l9, 1219504)) & 1) === 0))) { goto B104; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 3160) & 0xFFFFFFFF, ($l5 + 3640) & 0xFFFFFFFF, 80);
namespace\__fill($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, 0, 80);
$t16 = namespace\f74($l21, 80, 3644408341);
namespace\__copy($__bloodpdfEngineM, $t16, ($l5 + 3160) & 0xFFFFFFFF, 80);
goto B89;
B104:
$l22 = (namespace\__loadI64($l5 + 3656));
namespace\__storeI64($l5 + 3552, $l22);
$l23 = (namespace\__loadI64($l5 + 3648));
namespace\__storeI64($l5 + 3544, $l23);
$l24 = (namespace\__loadI64($l5 + 3640));
namespace\__storeI64($l5 + 3536, $l24);
namespace\__storeI64($l5 + 3640, 0);
namespace\__storeI64($l5 + 3648, 0);
namespace\__storeI64($l5 + 3656, 0);
$l25 = ($l24 & 0xFFFFFFFF);
$l26 = (int)(($l22 < -6917529027641081856));
$l27 = ($l26) ? (($l5 + 3536) & 0xFFFFFFFF) : $l25;
$l24 = 1;
$l23 = ($l26) ? (((($l22 >> 56) & 255)) & 31) : $l23;
$l28 = (\is_int($v64 = $l23 + -6) ? $v64 : namespace\__add64($l23, -6));
if ((!((4 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B132; }
if ((($l23 === 3))) { goto B131; }
goto B91;
B132:
$l23 = $l19;
$t22 = ($l28 & 0xFFFFFFFF);
if ($t22 === 0) { goto B143; } elseif ($t22 === 1) { goto B90; } elseif ($t22 === 2) { goto B90; } elseif ($t22 === 3) { goto B90; } elseif ($t22 === 4) { goto B142; } else { goto B143; }
B143:
$t23 = namespace\__loadI6432U((($l26) ? $l15 : (($l25 + 2) & 0xFFFFFFFF)));
$t24 = namespace\__loadI6432U($l27);
$l23 = ($t23 << (32 & 63)) | $t24;
if ((($l23 === 7885649516067843938))) { goto B147; }
if ((($l23 !== 8388068008381736296))) { goto B91; }
B147:
$l23 = $l20;
goto B93;
B142:
$l23 = $l19;
$l26 = (namespace\__loadI328U((($l26) ? $l16 : (($l25 + 1) & 0xFFFFFFFF))));
$t28 = ($l26 + 4294967191) & 0xFFFFFFFF;
if ($t28 === 0) { goto B160; } elseif ($t28 === 1) { goto B90; } elseif ($t28 === 2) { goto B90; } elseif ($t28 === 3) { goto B130; } else { goto B161; }
B161:
if ((($l26 !== 97))) { goto B91; }
$l26 = (namespace\f21($l27, 1051809, 10));
$l23 = ($l26) ? $l19 : $l20;
if ((($l26 === 0))) { goto B93; }
goto B90;
B160:
$l26 = (namespace\f21($l27, 1051820, 10));
$l23 = ($l26) ? $l19 : $l20;
if (($l26)) { goto B90; }
goto B93;
B131:
$t34 = namespace\__loadI648U((($l26) ? $l16 : (($l25 + 1) & 0xFFFFFFFF)));
$t35 = namespace\__loadI648U($l27);
$t36 = namespace\__loadI648U((($l26) ? $l15 : (($l25 + 2) & 0xFFFFFFFF)));
$l26 = (int)((((($t34 << (8 & 63)) | $t35) | ($t36 << (16 & 63))) !== 7368564));
$l23 = ($l26) ? $l19 : $l20;
if ((($l26 === 0))) { goto B93; }
goto B90;
B130:
$l26 = (namespace\f21($l27, 1053125, 10));
if ((((int)(($l26 === 0))) & $l14)) { goto B92; }
$l23 = \unpack('q', \pack('e', (($l4 & 1) ? (($l26) ? $l2 : $l3) : $l2)))[1];
goto B90;
B94:
$l7 = (namespace\__loadI64(0 + 1299160));
$l22 = $l7 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1)))) | ($l7 & -4294967296));
F931::run($l10, ($l10) ? ((($l12 === 0)) ? $l11 : 0) : $l11, $l12);
namespace\__storeI6432(0 + 1299160, $l7);
namespace\__copy($__bloodpdfEngineM, ($l5 + 32) & 0xFFFFFFFF, ($l5 + 3720) & 0xFFFFFFFF, 3128);
$l1 = (F140::run($l8, ($l5 + 32) & 0xFFFFFFFF));
goto B41;
B93:
if ((($l13 === 0))) { goto B90; }
B92:
$l24 = 0;
$l23 = 0;
goto B90;
B91:
$l23 = $l19;
B90:
namespace\f65(($l5 + 8) & 0xFFFFFFFF, $l9);
$l28 = (namespace\__loadI64($l5 + 24));
$l29 = (namespace\__loadI64($l5 + 16));
$l26 = (namespace\__loadI32($l5 + 12));
$l25 = (namespace\__loadI32($l5 + 8));
if ((((namespace\__loadI64($l5 + 3680)) < 1))) { goto B228; }
namespace\f64($l9);
B228:
namespace\__zero24($l9);
namespace\__storeI64($l5 + 3408, $l23);
namespace\__storeI64($l5 + 3400, $l24);
namespace\__storeI64($l5 + 3392, $l28);
namespace\__storeI64($l5 + 3384, $l29);
namespace\__storeI32($l5 + 3380, $l26);
namespace\__storeI32($l5 + 3376, $l25);
namespace\__storeI328($l5 + 3352, 0);
namespace\__storeI328($l5 + 3264, 0);
$l30 = (namespace\__loadF64($l0 + 4544));
$l31 = (namespace\__loadF64($l0 + 4552));
$l32 = (namespace\__loadF64($l5 + 3712));
$l33 = (namespace\__loadF64($l5 + 3704));
$l34 = (namespace\__loadF64($l5 + 6528));
$l35 = (namespace\__loadF64($l5 + 3688));
$l36 = (namespace\__loadF64($l5 + 3696));
namespace\__zero24($l18);
namespace\__storeI64($l17 + 8, 0);
namespace\__storeI64($l17, 0);
namespace\__storeI64($l1 + 13, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1, 0);
namespace\__storeF64($l5 + 3472, $l36);
namespace\__storeF64($l5 + 3464, $l31);
namespace\__storeF64($l5 + 3456, $l30);
namespace\__storeF64($l5 + 3448, $l35);
namespace\__storeF64($l5 + 3440, $l34);
namespace\__storeF64($l5 + 3496, $l33);
namespace\__storeF64($l5 + 3504, $l32);
F1005::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 3264) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l5 + 32)) !== 1))) { goto B276; }
$l30 = (namespace\__loadF64($l5 + 40));
$l23 = (namespace\__loadI64($l5 + 3392));
$l24 = (namespace\__loadI64($l5 + 3384));
$l28 = (namespace\__loadI64($l5 + 3432));
F1006::run(($l5 + 3264) & 0xFFFFFFFF);
if ((($l28 !== ((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $l24)))) { goto B275; }
namespace\__storeI328($l5 + 3256, 1);
namespace\__storeI64($l5 + 3248, 0);
namespace\__storeF64($l5 + 3240, $l30);
F1007::run(($l5 + 3720) & 0xFFFFFFFF, ($l5 + 3536) & 0xFFFFFFFF, ($l5 + 3240) & 0xFFFFFFFF);
if ((($l22 < 1))) { goto B89; }
namespace\f64(($l5 + 3536) & 0xFFFFFFFF);
goto B89;
B276:
F1006::run(($l5 + 3264) & 0xFFFFFFFF);
if ((($l22 < 1))) { goto B89; }
namespace\f64(($l5 + 3536) & 0xFFFFFFFF);
goto B89;
B275:
if ((($l22 < 1))) { goto B89; }
namespace\f64(($l5 + 3536) & 0xFFFFFFFF);
B89:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 80) & 0xFFFFFFFF;
continue 1;
}
B41:
$__bloodpdfEngineG0 = ($l5 + 6848) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
B37:
namespace\f48(1822204170, 2);
namespace\__trap();
}
}

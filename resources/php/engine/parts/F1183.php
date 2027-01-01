<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1183 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l7 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((($l1 < 14))) { goto B44; }
$t1 = namespace\__loadI64($l0 + 32);
if ((!namespace\__ltu64(((($l1 + 4294967282) & 0xFFFFFFFF)), $t1))) { goto B44; }
$l1 = ((namespace\__loadI32($l0 + 24)) + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = ($l1 + 4294944560) & 0xFFFFFFFF;
$l9 = $l3;
if ((($l3 <= (0.0)))) { goto B54; }
$l9 = (namespace\__fdiv((\floor((($l3 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B54:
$l10 = ((int)(($l4 == (0.0)))) & ((int)((($l5 & 255) !== 1)));
$l11 = (F1303::run($l8, $l6));
if (((((F1316::run($l2)) & 1) === 0))) { goto B62; }
if (((($l10 & ($l11 ^ 1)) !== 1))) { goto B66; }
if ((((namespace\__loadI64((($l1 + 4294946040) & 0xFFFFFFFF))) === 0))) { goto B66; }
$l12 = (namespace\__loadI64($l2 + 16));
$t12 = namespace\__loadI64($l2 + 8);
$l12 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t12;
if ((!namespace\__ltu64(-256, ((\is_int($v64 = $l12 + -256) ? $v64 : namespace\__add64($l12, -256)))))) { goto B66; }
F1537::run(($l7 + 144) & 0xFFFFFFFF, $l8, $l2, 0, $l12);
if ((((namespace\__loadI648U($l7 + 144)) !== 1))) { goto B66; }
$l12 = (namespace\__loadI64($l7 + 152));
$t17 = namespace\__loadI64((($l1 + 4294946064) & 0xFFFFFFFF));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B82; }
$t19 = namespace\__loadI64((($l1 + 4294946088) & 0xFFFFFFFF));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B38; }
$t21 = namespace\__loadI32((($l1 + 4294946056) & 0xFFFFFFFF));
$l2 = ((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t22 = namespace\__loadF32((($t21 + $l2) & 0xFFFFFFFF));
$t24 = namespace\__loadF32((((namespace\__loadI32((($l1 + 4294946080) & 0xFFFFFFFF))) + $l2) & 0xFFFFFFFF));
$t25 = namespace\__loadI3216U((($l1 + 4294945328) & 0xFFFFFFFF));
$l13 = (F1340::run($t22, $t24, $l3, $t25));
goto B37;
B82:
namespace\f48(1518329528, 66);
namespace\__trap();
B66:
F1538::run(($l7 + 120) & 0xFFFFFFFF, $l8, $l2, $l10, 0, $l11);
$l2 = (namespace\__loadI32($l7 + 120));
$l12 = (namespace\__loadI64($l7 + 128));
F1341::run(($l7 + 96) & 0xFFFFFFFF, $l8, (($l12 === 0)) ? 1299072 : $l2, $l12);
if ((((namespace\__loadI64($l7 + 136)) === 0))) { goto B110; }
namespace\f85($l2);
B110:
$t31 = namespace\__loadF64($l7 + 96);
$t32 = namespace\__loadF64($l7 + 104);
$t33 = namespace\__loadI3216U((($l1 + 4294945328) & 0xFFFFFFFF));
$t34 = F1340::run($t31, $t32, $l3, $t33);
$t35 = namespace\__loadI3216U($l7 + 112);
$l13 = $t34 + ($l4 * ((float)$t35));
goto B37;
B62:
$l13 = \floor((($l9 * (85.33333333333333)) + (1.0E-9)));
$l14 = 0;
$l15 = ($l1 + 4294945328) & 0xFFFFFFFF;
$t36 = namespace\__loadI3216U($l15);
$l16 = (F912::run($l3, $t36));
$l17 = 0;
if ((($l10 === 0))) { goto B131; }
$l17 = (int)(((namespace\__loadI64((($l1 + 4294944824) & 0xFFFFFFFF))) !== 0));
B131:
$l13 = $l13 * (0.01171875);
$l12 = (namespace\__loadI64($l2 + 16));
$l0 = (int)(($l12 < -6917529027641081856));
$l12 = ((($l12 >> 56) & 255)) & 31;
$l18 = (namespace\__loadI64($l2 + 8));
$l5 = (namespace\__loadI32($l2));
$l19 = (namespace\__loadI328U((($l1 + 4294945344) & 0xFFFFFFFF)));
if ((((namespace\__loadF64((($l1 + 4294945656) & 0xFFFFFFFF))) != $l9))) { goto B148; }
$t46 = namespace\__loadI328U((($l1 + 4294945664) & 0xFFFFFFFF));
if ((($l10 === $t46))) { goto B148; }
$l20 = (namespace\__loadI64((($l1 + 4294945616) & 0xFFFFFFFF)));
$l14 = (int)(($l20 !== 0));
if ((($l20 === 0))) { goto B148; }
if (((($l19 & 1) === 0))) { goto B148; }
$l14 = (int)(((namespace\__loadI64((($l1 + 4294945992) & 0xFFFFFFFF))) !== 0));
B148:
$l21 = ($l10) ? (0.0) : $l13;
$l18 = ($l0) ? $l12 : $l18;
$l5 = ($l0) ? $l2 : $l5;
$l22 = ($l1 + 4294945608) & 0xFFFFFFFF;
$l23 = ($l1 + 4294944824) & 0xFFFFFFFF;
$l24 = ($l1 + 4294944816) & 0xFFFFFFFF;
$l25 = ($l1 + 4294944848) & 0xFFFFFFFF;
$l26 = ($l1 + 4294944840) & 0xFFFFFFFF;
$l27 = ($l1 + 4294944936) & 0xFFFFFFFF;
$l28 = ($l1 + 4294944944) & 0xFFFFFFFF;
$l29 = ($l1 + 4294945616) & 0xFFFFFFFF;
$l30 = ($l1 + 4294945984) & 0xFFFFFFFF;
$l31 = ($l1 + 4294945992) & 0xFFFFFFFF;
$l12 = 0;
$l14 = $l14 ^ 1;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l13 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B37; }
$l1 = (namespace\__loadI328U((($l5 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l20 = $l1;
$l35 = ($l1 + 4294967264) & 0xFFFFFFFF;
$l0 = $l35 & 255;
if (($l14 | ((int)(($l0 > 94))))) { goto B194; }
$l36 = $l33 & 255;
if (($l32 & ((int)(($l36 === 0))))) { goto B193; }
if ((($l17 === 0))) { goto B202; }
if (((F1311::run($l8, $l1)) & 1)) { goto B193; }
B202:
if (((($l11 & 1) === 0))) { goto B209; }
if (((F86::run($l8, $l1, $l6)) & 1)) { goto B193; }
B209:
$l37 = $l35 & 255;
if ((((($l32 & $l19) & 1) === 0))) { goto B217; }
$l35 = ($l36 + 4294967264) & 0xFFFFFFFF;
if (((($l35 & 255) !== $l35))) { goto B43; }
$l38 = namespace\__add64((namespace\__mul64(($l35 & 255), 95)), $l37);
$t64 = namespace\__loadI64($l31);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B42; }
$l35 = (namespace\__loadI3216U((((namespace\__loadI32($l30)) + (((($l38 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l35 === 0))) { goto B217; }
if ((($l35 === 32768))) { goto B193; }
$t70 = namespace\__loadI3216U($l15);
$l13 = $l13 + ($l9 * (namespace\__fdiv((namespace\__fdiv((((float)namespace\__s32((namespace\__s16_32($l35 & 65535)))) * (1000.0)), ((float)$t70))), (1000.0))));
B217:
$t71 = namespace\__loadI64($l29);
if ((!(($l37 ^ \PHP_INT_MIN) < ($t71 ^ \PHP_INT_MIN)))) { goto B41; }
$t73 = namespace\__loadI64($l28);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t73 ^ \PHP_INT_MIN)))) { goto B40; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$t76 = namespace\__loadF64((((namespace\__loadI32($l22)) + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $l13 + ($l4 + $t76);
$l32 = 1;
$l34 = (namespace\__loadI3216U((((namespace\__loadI32($l27)) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l33 = $l1;
continue 1;
B194:
if ((($l0 < 95))) { goto B193; }
F120::run(($l7 + 80) & 0xFFFFFFFF, $l2, $l12);
$l12 = (namespace\__loadI64($l7 + 88));
$l1 = (namespace\__loadI32($l7 + 80));
if (((F82::run($l1)) & 1)) { continue 1; }
$l35 = 0;
$l20 = $l12;
$l36 = (F79::run($l8, $l1));
$l0 = $l36;
if (($l17 & ((int)((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))))) { goto B192; }
goto B191;
B193:
namespace\__storeI32($l7 + 80, $l1);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
namespace\__storeI64($l7 + 88, $l12);
$t86 = namespace\__loadI64($l28);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t86 ^ \PHP_INT_MIN)))) { goto B39; }
$l36 = (namespace\__loadI3216U((((namespace\__loadI32($l27)) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($l17 & ((int)((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))))) { goto B282; }
$l20 = $l12;
$l35 = $l1;
$l0 = $l36;
goto B191;
B282:
$l35 = $l1;
$l20 = $l12;
$l0 = $l36;
if (((((F1311::run($l8, $l1)) & 1) === 0))) { goto B191; }
B192:
F120::run(($l7 + 64) & 0xFFFFFFFF, $l2, $l12);
$l37 = (namespace\__loadI64($l7 + 72));
$t94 = namespace\__loadI32($l7 + 64);
$t95 = F79::run($l8, $t94);
$l0 = (($l36 << (16 & 31)) & 0xFFFFFFFF) | ($t95 & 65535);
if ((!(($l37 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B303; }
if ((((namespace\__loadI64($l25)) === 0))) { goto B303; }
F120::run(($l7 + 48) & 0xFFFFFFFF, $l2, $l37);
$l20 = (namespace\__loadI64($l7 + 56));
$t100 = namespace\__loadI32($l7 + 48);
$l39 = (F79::run($l8, $t100));
$t102 = namespace\__loadI32($l26);
$l38 = (namespace\__loadI64($l25));
$l38 = (F933::run((($l38 === 0)) ? 1299072 : $t102, $l38, $l0, $l39));
if (((($l38 & 255) !== 1))) { goto B303; }
$l0 = (((($l38 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l35 = 0;
goto B191;
B303:
$t106 = namespace\__loadI32($l24);
$l20 = (namespace\__loadI64($l23));
F1309::run($l7, (($l20 === 0)) ? 1299072 : $t106, $l20, $l0);
if (((((namespace\__loadI64($l7)) & 255) === 1))) { goto B330; }
$l20 = $l12;
$l0 = $l36;
goto B191;
B330:
$l0 = ((namespace\__loadI64($l7 + 8)) & 0xFFFFFFFF);
$l35 = 0;
$l20 = $l37;
B191:
if (((($l11 & ((int)(($l20 === $l12)))) !== 1))) { goto B343; }
$l0 = (F1016::run($l8, $l1, $l36, $l6));
$l35 = ((($l0 & 65535) === ($l36 & 65535))) ? $l35 : 0;
B343:
if ((((($l32 & $l19) & 1) === 0))) { goto B350; }
$l3 = (F1312::run($l8, ((($l33 & 255) << (8 & 31)) & 0xFFFFFFFF) | $l35, (($l34 << (16 & 31)) & 0xFFFFFFFF) | ($l0 & 65535)));
if ((($l3 == (0.0)))) { goto B350; }
$l13 = $l13 + ($l9 * (namespace\__fdiv($l3, (1000.0))));
B350:
if (($l10)) { goto B360; }
$l3 = (F1306::run($l8, $l0, $l21));
goto B359;
B360:
$t118 = F1307::run($l8, $l0);
$l3 = $l16 * ((float)($t118 & 65535));
B359:
$l13 = $l13 + ($l4 + $l3);
$l32 = 1;
$l33 = $l35;
$l34 = $l0;
$l12 = $l20;
continue 1;
}
B44:
F1329::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B379; }
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = \unpack('e', \pack('q', $t121))[1];
goto B37;
B379:
$l1 = (($l1 < 14)) ? (($l1 + 4294967295) & 0xFFFFFFFF) : 4294967295;
$l0 = (($l1 < 13)) ? (($l1 + 1) & 0xFFFFFFFF) : 0;
$l12 = (namespace\__loadI64($l2 + 16));
$t123 = namespace\__loadI64($l2 + 8);
$l18 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t123;
$l13 = 0.0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B37; }
F120::run(($l7 + 32) & 0xFFFFFFFF, $l2, $l12);
$l12 = (namespace\__loadI64($l7 + 40));
$l1 = (namespace\__loadI32($l7 + 32));
if (((F82::run($l1)) & 1)) { continue 1; }
$t129 = F1308::run($l0, $l1);
$l13 = $l13 + ($l4 + ($l3 * (namespace\__fdiv(((float)($t129 & 65535)), (1000.0)))));
continue 1;
}
B43:
namespace\f45(1518329528, 245);
namespace\__trap();
B42:
namespace\f48(1518329528, 239);
namespace\__trap();
B41:
namespace\f48(1518329528, 283);
namespace\__trap();
B40:
namespace\f48(1518329528, 291);
namespace\__trap();
B39:
namespace\f48(1518329528, 339);
namespace\__trap();
B38:
namespace\f48(1518329528, 71);
namespace\__trap();
B37:
$__bloodpdfEngineG0 = ($l7 + 176) & 0xFFFFFFFF;
return $l13;
}
}

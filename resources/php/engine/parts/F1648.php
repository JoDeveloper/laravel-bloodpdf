<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1648 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l8 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, 0, 48);
$l9 = (namespace\__loadI32($l1));
$l10 = (namespace\__loadI64($l1 + 8));
$l11 = (int)(($l10 === 0));
F631::run(($l8 + 288) & 0xFFFFFFFF, ($l11) ? 1298688 : $l9, $l10, $l0);
$l12 = (namespace\__loadI64($l8 + 328));
$l13 = (namespace\__loadI64($l8 + 320));
$l14 = (namespace\__loadI32($l8 + 312));
$l15 = (namespace\__loadI64($l8 + 304));
$l16 = (namespace\__loadI64($l8 + 296));
$l17 = (namespace\__loadI32($l8 + 288));
$l18 = 0;
$l19 = 0;
if (($l11)) { goto B58; }
namespace\f78($l8, 0, 0, 0, 1, $l10, 0, 3952520397);
$l18 = (namespace\__loadI32($l8));
$l19 = (namespace\__loadI64($l8 + 16));
B58:
namespace\__store24($l8 + 264, $l19, 0, $l18);
$l18 = ($l9 + 84) & 0xFFFFFFFF;
$l19 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B74; }
$t12 = namespace\__loadI64($l0 + 1568);
$l11 = (namespace\__loadI32($l18));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B73; }
$l11 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF)));
namespace\__storeI328((namespace\f74(($l8 + 264) & 0xFFFFFFFF, 1, 3952520397)), $l11);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 1;
}
B74:
$l20 = (namespace\__loadI32($l8 + 264));
$l21 = ($l20 + 1) & 0xFFFFFFFF;
$l22 = ($l17 + 8) & 0xFFFFFFFF;
$l23 = ($l14 + 8) & 0xFFFFFFFF;
$l24 = ($l0 + 2144) & 0xFFFFFFFF;
$l25 = ((($l8 + 24) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l26 = ((($l8 + 24) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l27 = ((($l8 + 160) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l28 = ((($l8 + 160) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l29 = (namespace\__loadF64($l3));
$l30 = (namespace\__loadI328U($l4));
$l31 = (namespace\__loadI64($l1 + 16));
$l32 = (namespace\__loadI64($l8 + 272));
$l18 = $l9;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l19))) { goto B119; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 160) & 0xFFFFFFFF, $l18, 104);
if ((($l31 !== 0))) { goto B123; }
F329::run(($l8 + 160) & 0xFFFFFFFF);
B123:
$t25 = namespace\__loadI64($l0 + 1568);
$l11 = (namespace\__loadI32($l8 + 244));
if (((($l11 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B118; }
namespace\f48(1976260198, 41);
namespace\__trap();
B119:
if ((((namespace\__loadI64($l8 + 280)) === 0))) { goto B136; }
namespace\f85($l20);
B136:
if ((($l12 === 0))) { goto B142; }
namespace\f85($l14);
B142:
if ((($l15 === 0))) { goto B147; }
namespace\f85($l17);
B147:
$l19 = (namespace\__loadI64(0 + 1298456));
$l7 = $l19 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l7 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)))) | ($l19 & -4294967296));
namespace\f153($l9, ($l9) ? ((($l31 === 0)) ? $l10 : 0) : $l10, $l31);
namespace\__storeI6432(0 + 1298456, $l19);
$__bloodpdfEngineG0 = ($l8 + 336) & 0xFFFFFFFF;
return;
B118:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l1 = (namespace\__loadI328U($l8 + 263));
$l33 = (namespace\__loadI32($l8 + 248));
$l34 = (namespace\__loadF64($l8 + 184));
$l35 = (namespace\__loadF64($l8 + 176));
$l36 = (namespace\__loadF64($l8 + 168));
$l37 = (namespace\__loadF64($l8 + 160));
$l38 = ((namespace\__loadI32($l0 + 1560)) + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l38 + 3036)) & 6) === 2))) { goto B175; }
$l38 = (namespace\__loadI328U($l38 + 3083));
if (((((F416::run($l30)) & 1) === 0))) { goto B183; }
F568::run($l0, $l30);
$l30 = 0;
namespace\__storeI328($l4, 0);
B183:
F110::run(($l8 + 128) & 0xFFFFFFFF, $l33, $l24);
$l39 = (namespace\__loadF64($l8 + 128));
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B198; }
if ((($l39 >= (0.0)))) { goto B197; }
B198:
if (((((int)(($l29 <= (0.0)))) === 0))) { goto B204; }
if ((($l39 <= (0.0)))) { goto B196; }
B204:
$l29 = $l29 + $l39;
goto B194;
B197:
if ((($l29 > $l39))) { goto B194; }
if ((($l29 != $l39))) { goto B195; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l39))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
goto B194;
B196:
if ((($l29 < $l39))) { goto B194; }
if ((($l29 != $l39))) { goto B195; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l39))[1]) | (\unpack('q', \pack('e', $l29))[1]))))[1];
goto B194;
B195:
$l29 = $l39;
B194:
if (((namespace\__loadI328U($l0 + 3254)))) { goto B229; }
if (((((int)(($l29 > (0.0)))) === 0))) { goto B233; }
$t57 = namespace\f414($l0);
if (((((int)(($l29 <= $t57))) === 0))) { goto B236; }
$t59 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l29 + $t59);
goto B229;
B236:
F417::run($l0);
goto B229;
B233:
if (((((int)(($l29 < (0.0)))) === 0))) { goto B229; }
$t61 = namespace\__loadF64($l0 + 3144);
$l29 = $l29 + $t61;
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B250; }
if ((($l29 != (0.0)))) { goto B249; }
B250:
$l29 = 0.0;
B249:
namespace\__storeF64($l0 + 3144, $l29);
B229:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B262; }
if (((namespace\__loadI328U($l0 + 3254)) & 1)) { goto B262; }
if (((($l38 & 255) === 2))) { goto B268; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B174; }
if ((((namespace\__loadI328U($l21)) !== 2))) { goto B262; }
B268:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B115; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B114; }
$l29 = (namespace\__loadF64($l22)) - ($l36 + $l34);
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B282; }
if ((($l29 != (0.0)))) { goto B281; }
B282:
$l29 = 0.0;
B281:
$t76 = namespace\__loadF64($l23);
$l29 = ($l29 + $l34) + $t76;
$t77 = namespace\f414($l0);
if (((((int)(($l29 > ($t77 + (0.02))))) === 0))) { goto B262; }
$t79 = F403::run($l0);
if (((((int)(($l29 <= ($t79 + (0.02))))) === 0))) { goto B262; }
F417::run($l0);
B262:
$l29 = (namespace\__loadF64($l8 + 144));
namespace\__storeF64($l3, $l29);
if (((((F416::run($l38)) & 1) === 0))) { goto B175; }
namespace\__storeI328($l4, $l38);
$l30 = $l38;
B175:
namespace\__storeF64($l8 + 48, $l34);
namespace\__storeF64($l8 + 40, $l35);
namespace\__storeF64($l8 + 32, $l36);
namespace\__storeF64($l8 + 24, $l37);
namespace\__copy($__bloodpdfEngineM, $l26, $l28, 52);
namespace\__storeI64($l25, (namespace\__loadI64($l27)));
namespace\__storeI32($l25 + 7, (namespace\__loadI32($l27 + 7)));
namespace\__storeI32($l8 + 112, $l33);
namespace\__storeI32($l8 + 108, $l11);
namespace\__storeI328($l8 + 127, $l1);
$t86 = namespace\__loadI32($l0 + 4344);
$l40 = (namespace\__loadI64($l0 + 4352));
F407::run($l0, ($l8 + 24) & 0xFFFFFFFF, ($l1 & 16) ? (0.0) : $l2, (($l40 === 0)) ? 1298688 : $t86, $l40, $l5, $l6, $l7);
$t88 = namespace\__loadI32($l0 + 4344);
$l40 = (namespace\__loadI64($l0 + 4352));
$t90 = namespace\__loadI6432U($l0 + 3208);
F420::run($l0, (($l40 === 0)) ? 1298688 : $t88, $l40, $l5, $l6, $l7, $t90);
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ($l22 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 1;
B174:
break;
}
namespace\f48(1976260198, 180);
namespace\__trap();
B115:
namespace\f48(1976260198, 190);
namespace\__trap();
B114:
namespace\f48(1976260198, 209);
namespace\__trap();
B73:
namespace\f48(1976260198, 18);
namespace\__trap();
}
}

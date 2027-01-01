<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1650 {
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
$l27 = 0.0;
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
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0;
$l44 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, 0, 48);
$l9 = (namespace\__loadI32($l1));
$l10 = (namespace\__loadI64($l1 + 8));
$l11 = (int)(($l10 === 0));
F674::run(($l8 + 288) & 0xFFFFFFFF, ($l11) ? 1299392 : $l9, $l10, $l0);
$l12 = (namespace\__loadI64($l8 + 328));
$l13 = (namespace\__loadI64($l8 + 320));
$l14 = (namespace\__loadI32($l8 + 312));
$l15 = (namespace\__loadI64($l8 + 304));
$l16 = (namespace\__loadI64($l8 + 296));
$l17 = (namespace\__loadI32($l8 + 288));
$l18 = 0;
$l19 = 0;
if (($l11)) { goto B62; }
namespace\f78($l8, 0, 0, 0, 1, $l10, 0, 3952520397);
$l18 = (namespace\__loadI32($l8));
$l19 = (namespace\__loadI64($l8 + 16));
B62:
namespace\__store24($l8 + 264, $l19, 0, $l18);
$l18 = ($l9 + 84) & 0xFFFFFFFF;
$l19 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B80; }
$t12 = namespace\__loadI64($l0 + 1568);
$l11 = (namespace\__loadI32($l18));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B79; }
$l11 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF)));
namespace\__storeI328((namespace\f74(($l8 + 264) & 0xFFFFFFFF, 1, 3952520397)), $l11);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 1;
}
B80:
$l20 = (namespace\__loadI32($l8 + 264));
$l21 = ($l20 + 1) & 0xFFFFFFFF;
$l22 = ($l17 + 8) & 0xFFFFFFFF;
$l23 = ($l14 + 8) & 0xFFFFFFFF;
$l24 = ($l0 + 2144) & 0xFFFFFFFF;
$l25 = ((($l8 + 24) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l18 = ((($l8 + 24) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l26 = ((($l8 + 160) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l11 = ((($l8 + 160) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l3));
$l28 = (namespace\__loadI328U($l4));
$l29 = (namespace\__loadI64($l1 + 16));
$l30 = (namespace\__loadI64($l8 + 272));
$l1 = $l9;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l19))) { goto B125; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 160) & 0xFFFFFFFF, $l1, 104);
if ((($l29 !== 0))) { goto B129; }
F310::run(($l8 + 160) & 0xFFFFFFFF);
B129:
$l31 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l32 = (namespace\__loadI64($l8 + 208));
$l33 = (namespace\__loadI64($l8 + 200));
$l34 = (namespace\__loadI32($l8 + 192));
if ((((namespace\__loadI328U($l0 + 3271)) === 0))) { goto B124; }
namespace\f456($l34, $l33, $l32);
if ((((namespace\__loadI64($l8 + 280)) === 0))) { goto B145; }
namespace\f85($l20);
B145:
if ((($l12 === 0))) { goto B151; }
namespace\f85($l14);
B151:
if ((($l15 === 0))) { goto B77; }
goto B78;
B125:
if ((((namespace\__loadI64($l8 + 280)) === 0))) { goto B160; }
namespace\f85($l20);
B160:
if ((($l12 === 0))) { goto B166; }
namespace\f85($l14);
B166:
$l31 = $l10;
if (((((int)(($l15 === 0))) === 0))) { goto B78; }
goto B77;
B124:
$t38 = namespace\__loadI64($l0 + 1568);
$l35 = (namespace\__loadI32($l8 + 244));
if ((!(($l35 ^ \PHP_INT_MIN) < ($t38 ^ \PHP_INT_MIN)))) { goto B180; }
$l36 = (namespace\__loadI328U($l8 + 263));
$l37 = (namespace\__loadI32($l8 + 248));
$l38 = (namespace\__loadI32($l8 + 196));
$l39 = (namespace\__loadF64($l8 + 184));
$l40 = (namespace\__loadF64($l8 + 176));
$l41 = (namespace\__loadF64($l8 + 168));
$l42 = (namespace\__loadF64($l8 + 160));
$l43 = ((namespace\__loadI32($l0 + 1560)) + ((($l35 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l43 + 3036)) & 6) === 2))) { goto B177; }
$l43 = (namespace\__loadI328U($l43 + 3083));
if (((((F466::run($l28)) & 1) === 0))) { goto B207; }
F610::run($l0, $l28);
$l28 = 0;
namespace\__storeI328($l4, 0);
B207:
F111::run(($l8 + 128) & 0xFFFFFFFF, $l37, $l24);
$l44 = (namespace\__loadF64($l8 + 128));
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B220; }
if ((($l44 >= (0.0)))) { goto B219; }
B220:
if (((((int)(($l27 <= (0.0)))) === 0))) { goto B226; }
if ((($l44 <= (0.0)))) { goto B218; }
B226:
$l27 = $l27 + $l44;
goto B178;
B219:
if ((($l27 > $l44))) { goto B178; }
if ((($l27 != $l44))) { goto B179; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l44))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B178;
B218:
if ((($l27 < $l44))) { goto B178; }
if ((($l27 != $l44))) { goto B179; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l44))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B178;
B180:
namespace\f48(1976260198, 49);
namespace\__trap();
B179:
$l27 = $l44;
B178:
if (((namespace\__loadI328U($l0 + 3270)))) { goto B254; }
if (((((int)(($l27 > (0.0)))) === 0))) { goto B258; }
$t66 = namespace\f464($l0);
if (((((int)(($l27 <= $t66))) === 0))) { goto B261; }
$t68 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l27 + $t68);
goto B254;
B261:
F467::run($l0);
goto B254;
B258:
if (((((int)(($l27 < (0.0)))) === 0))) { goto B254; }
$t70 = namespace\__loadF64($l0 + 3144);
$l27 = $l27 + $t70;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B275; }
if ((($l27 != (0.0)))) { goto B274; }
B275:
$l27 = 0.0;
B274:
namespace\__storeF64($l0 + 3144, $l27);
B254:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B287; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B287; }
if (((($l43 & 255) === 2))) { goto B293; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B176; }
if ((((namespace\__loadI328U($l21)) !== 2))) { goto B287; }
B293:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B121; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B120; }
$l27 = (namespace\__loadF64($l22)) - ($l41 + $l39);
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B307; }
if ((($l27 != (0.0)))) { goto B306; }
B307:
$l27 = 0.0;
B306:
$t85 = namespace\__loadF64($l23);
$l27 = ($l27 + $l39) + $t85;
$t86 = namespace\f464($l0);
if (((((int)(($l27 > ($t86 + (0.02))))) === 0))) { goto B287; }
$t88 = F451::run($l0);
if (((((int)(($l27 <= ($t88 + (0.02))))) === 0))) { goto B287; }
F467::run($l0);
B287:
$l27 = (namespace\__loadF64($l8 + 144));
namespace\__storeF64($l3, $l27);
if (((((F466::run($l43)) & 1) === 0))) { goto B177; }
namespace\__storeI328($l4, $l43);
$l28 = $l43;
B177:
namespace\__storeI64($l18, (namespace\__loadI64($l11)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l11 + 16)));
namespace\__storeI32($l18 + 24, (namespace\__loadI32($l11 + 24)));
namespace\__storeI64($l8 + 72, $l32);
namespace\__storeI64($l8 + 64, $l33);
namespace\__storeI32($l8 + 60, $l38);
namespace\__storeI32($l8 + 56, $l34);
namespace\__storeF64($l8 + 48, $l39);
namespace\__storeF64($l8 + 40, $l40);
namespace\__storeF64($l8 + 32, $l41);
namespace\__storeF64($l8 + 24, $l42);
namespace\__storeI32($l8 + 112, $l37);
namespace\__storeI32($l8 + 108, $l35);
namespace\__storeI32($l25 + 7, (namespace\__loadI32($l26 + 7)));
namespace\__storeI64($l25, (namespace\__loadI64($l26)));
namespace\__storeI328($l8 + 127, $l36);
$t99 = namespace\__loadI32($l0 + 4360);
$l31 = (namespace\__loadI64($l0 + 4368));
F455::run($l0, ($l8 + 24) & 0xFFFFFFFF, ($l36 & 16) ? (0.0) : $l2, (($l31 === 0)) ? 1299392 : $t99, $l31, $l5, $l6, $l7);
$t101 = namespace\__loadI32($l0 + 4360);
$l31 = (namespace\__loadI64($l0 + 4368));
$t103 = namespace\__loadI6432U($l0 + 3224);
F469::run($l0, (($l31 === 0)) ? 1299392 : $t101, $l31, $l5, $l6, $l7, $t103);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ($l22 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
B176:
break;
}
namespace\f48(1976260198, 188);
namespace\__trap();
B121:
namespace\f48(1976260198, 198);
namespace\__trap();
B120:
namespace\f48(1976260198, 217);
namespace\__trap();
B79:
namespace\f48(1976260198, 18);
namespace\__trap();
B78:
namespace\f85($l17);
B77:
$l19 = (namespace\__loadI64(0 + 1299160));
$l7 = $l19 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l7 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)))) | ($l19 & -4294967296));
if ((($l9 === 0))) { goto B395; }
if ((($l29 === 0))) { goto B395; }
$l19 = (\is_int($v64 = $l10 - $l31) ? $v64 : namespace\__sub64($l10, $l31));
$l0 = (int)((($l10 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)));
$l10 = 0;
$l19 = ($l0) ? 0 : $l19;
$l0 = ((((namespace\__mul32((($l31 & 0xFFFFFFFF)), 104)) + $l9) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B395; }
$t108 = namespace\__loadI32($l0);
$t109 = namespace\__loadI64($l0 + 8);
$t110 = namespace\__loadI64($l0 + 16);
namespace\f456($t108, $t109, $t110);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
B395:
namespace\f154($l9, $l10, $l29);
namespace\__storeI6432(0 + 1299160, $l7);
$__bloodpdfEngineG0 = ($l8 + 336) & 0xFFFFFFFF;
}
}

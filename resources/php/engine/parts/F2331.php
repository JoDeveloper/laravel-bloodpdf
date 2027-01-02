<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2331 {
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
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 304) & 0xFFFFFFFF, 0, 48);
$l9 = (namespace\__loadI32($l1));
$l10 = (namespace\__loadI64($l1 + 8));
$l11 = (int)(($l10 === 0));
F698::run(($l8 + 304) & 0xFFFFFFFF, ($l11) ? 1299584 : $l9, $l10, $l0);
$l12 = (namespace\__loadI64($l8 + 344));
$l13 = (namespace\__loadI64($l8 + 336));
$l14 = (namespace\__loadI32($l8 + 328));
$l15 = (namespace\__loadI64($l8 + 320));
$l16 = (namespace\__loadI64($l8 + 312));
$l17 = (namespace\__loadI32($l8 + 304));
$l18 = 0;
$l19 = 0;
if (($l11)) { goto B63; }
namespace\f73($l8, 0, 0, 0, 1, $l10, 0, 3952520397);
$l18 = (namespace\__loadI32($l8));
$l19 = (namespace\__loadI64($l8 + 16));
B63:
namespace\__store24($l8 + 280, $l19, 0, $l18);
$l18 = ($l9 + 84) & 0xFFFFFFFF;
$l19 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B81; }
$t12 = namespace\__loadI64($l0 + 1592);
$l11 = (namespace\__loadI32($l18));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B80; }
$l11 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3106));
namespace\__storeI328((namespace\f69(($l8 + 280) & 0xFFFFFFFF, 1, 3952520397)), $l11);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l18 = ($l18 + 112) & 0xFFFFFFFF;
continue 1;
}
B81:
$l20 = (namespace\__loadI32($l8 + 280));
$l21 = ($l20 + 1) & 0xFFFFFFFF;
$l22 = ($l17 + 8) & 0xFFFFFFFF;
$l23 = ($l14 + 8) & 0xFFFFFFFF;
$l24 = ($l0 + 2192) & 0xFFFFFFFF;
$l25 = ((($l8 + 24) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l18 = ((($l8 + 24) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l26 = ((($l8 + 168) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l11 = ((($l8 + 168) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l3));
$l28 = (namespace\__loadI328U($l4));
$l29 = (namespace\__loadI64($l1 + 16));
$l30 = (namespace\__loadI64($l8 + 288));
$l1 = $l9;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l19))) { goto B126; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 168) & 0xFFFFFFFF, $l1, 112);
if ((($l29 !== 0))) { goto B130; }
F424::run(($l8 + 168) & 0xFFFFFFFF);
B130:
$l31 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l32 = (namespace\__loadI64($l8 + 216));
$l33 = (namespace\__loadI64($l8 + 208));
$l34 = (namespace\__loadI32($l8 + 200));
if ((((namespace\__loadI328U($l0 + 3495)) === 0))) { goto B125; }
namespace\f442($l34, $l33, $l32);
if ((((namespace\__loadI64($l8 + 296)) === 0))) { goto B146; }
namespace\f80($l20);
B146:
if ((($l12 === 0))) { goto B152; }
namespace\f80($l14);
B152:
if ((($l15 === 0))) { goto B78; }
goto B79;
B126:
if ((((namespace\__loadI64($l8 + 296)) === 0))) { goto B161; }
namespace\f80($l20);
B161:
if ((($l12 === 0))) { goto B167; }
namespace\f80($l14);
B167:
$l31 = $l10;
if (((((int)(($l15 === 0))) === 0))) { goto B79; }
goto B78;
B125:
$t38 = namespace\__loadI64($l0 + 1592);
$l35 = (namespace\__loadI32($l8 + 252));
if ((!(($l35 ^ \PHP_INT_MIN) < ($t38 ^ \PHP_INT_MIN)))) { goto B181; }
$l36 = (namespace\__loadI32($l8 + 276));
$l37 = (namespace\__loadI328U($l8 + 275));
$l38 = (namespace\__loadI32($l8 + 256));
$l39 = (namespace\__loadI32($l8 + 204));
$l40 = (namespace\__loadF64($l8 + 192));
$l41 = (namespace\__loadF64($l8 + 184));
$l42 = (namespace\__loadF64($l8 + 176));
$l43 = (namespace\__loadF64($l8 + 168));
$l44 = ((namespace\__loadI32($l0 + 1584)) + ((($l35 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l44 + 3060)) & 6) === 2))) { goto B178; }
$l44 = (namespace\__loadI328U($l44 + 3107));
if (((((F452::run($l28)) & 1) === 0))) { goto B210; }
F631::run($l0, $l28);
$l28 = 0;
namespace\__storeI328($l4, 0);
B210:
F537::run(($l8 + 136) & 0xFFFFFFFF, $l38, $l24);
$l45 = (namespace\__loadF64($l8 + 136));
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B223; }
if ((($l45 >= (0.0)))) { goto B222; }
B223:
if (((((int)(($l27 <= (0.0)))) === 0))) { goto B229; }
if ((($l45 <= (0.0)))) { goto B221; }
B229:
$l27 = $l27 + $l45;
goto B179;
B222:
if ((($l27 > $l45))) { goto B179; }
if ((($l27 != $l45))) { goto B180; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B179;
B221:
if ((($l27 < $l45))) { goto B179; }
if ((($l27 != $l45))) { goto B180; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B179;
B181:
namespace\f48(1976260198, 49);
namespace\__trap();
B180:
$l27 = $l45;
B179:
if (((namespace\__loadI328U($l0 + 3494)))) { goto B257; }
if (((((int)(($l27 > (0.0)))) === 0))) { goto B261; }
$t67 = namespace\f440($l0);
if (((((int)(($l27 <= $t67))) === 0))) { goto B264; }
$t69 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l27 + $t69);
goto B257;
B264:
F453::run($l0);
goto B257;
B261:
if (((((int)(($l27 < (0.0)))) === 0))) { goto B257; }
$t71 = namespace\__loadF64($l0 + 3368);
$l27 = $l27 + $t71;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B278; }
if ((($l27 != (0.0)))) { goto B277; }
B278:
$l27 = 0.0;
B277:
namespace\__storeF64($l0 + 3368, $l27);
B257:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B290; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B290; }
if (((($l44 & 255) === 2))) { goto B296; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B177; }
if ((((namespace\__loadI328U($l21)) !== 2))) { goto B290; }
B296:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B122; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B121; }
$l27 = (namespace\__loadF64($l22)) - ($l42 + $l40);
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B310; }
if ((($l27 != (0.0)))) { goto B309; }
B310:
$l27 = 0.0;
B309:
$t86 = namespace\__loadF64($l23);
$l27 = ($l27 + $l40) + $t86;
$t87 = namespace\f440($l0);
if (((((int)(($l27 > ($t87 + (0.02))))) === 0))) { goto B290; }
$t89 = F455::run($l0);
if (((((int)(($l27 <= ($t89 + (0.02))))) === 0))) { goto B290; }
F453::run($l0);
B290:
$l27 = (namespace\__loadF64($l8 + 152));
namespace\__storeF64($l3, $l27);
if (((((F452::run($l44)) & 1) === 0))) { goto B178; }
namespace\__storeI328($l4, $l44);
$l28 = $l44;
B178:
namespace\__storeI64($l18, (namespace\__loadI64($l11)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l11 + 16)));
namespace\__storeI32($l18 + 24, (namespace\__loadI32($l11 + 24)));
namespace\__storeI64($l8 + 72, $l32);
namespace\__storeI64($l8 + 64, $l33);
namespace\__storeI32($l8 + 60, $l39);
namespace\__storeI32($l8 + 56, $l34);
namespace\__storeF64($l8 + 48, $l40);
namespace\__storeF64($l8 + 40, $l41);
namespace\__storeF64($l8 + 32, $l42);
namespace\__storeF64($l8 + 24, $l43);
namespace\__storeI32($l8 + 112, $l38);
namespace\__storeI32($l8 + 108, $l35);
namespace\__storeI64($l25 + 7, (namespace\__loadI64($l26 + 7)));
namespace\__storeI64($l25, (namespace\__loadI64($l26)));
namespace\__storeI32($l8 + 132, $l36);
namespace\__storeI328($l8 + 131, $l37);
$t100 = namespace\__loadI32($l0 + 4624);
$l31 = (namespace\__loadI64($l0 + 4632));
F441::run($l0, ($l8 + 24) & 0xFFFFFFFF, ($l37 & 16) ? (0.0) : $l2, (($l31 === 0)) ? 1299584 : $t100, $l31, $l5, $l6, $l7);
$t102 = namespace\__loadI32($l0 + 4624);
$l31 = (namespace\__loadI64($l0 + 4632));
$t104 = namespace\__loadI6432U($l0 + 3448);
F456::run($l0, (($l31 === 0)) ? 1299584 : $t102, $l31, $l5, $l6, $l7, $t104);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ($l22 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
B177:
break;
}
namespace\f48(1976260198, 188);
namespace\__trap();
B122:
namespace\f48(1976260198, 198);
namespace\__trap();
B121:
namespace\f48(1976260198, 217);
namespace\__trap();
B80:
namespace\f48(1976260198, 18);
namespace\__trap();
B79:
namespace\f80($l17);
B78:
$l19 = (namespace\__loadI64(0 + 1299352));
$l7 = $l19 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l7 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)))) | ($l19 & -4294967296));
if ((($l9 === 0))) { goto B399; }
if ((($l29 === 0))) { goto B399; }
$l19 = (\is_int($v64 = $l10 - $l31) ? $v64 : namespace\__sub64($l10, $l31));
$l0 = (int)((($l10 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)));
$l10 = 0;
$l19 = ($l0) ? 0 : $l19;
$l0 = ((((namespace\__mul32((($l31 & 0xFFFFFFFF)), 112)) + $l9) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B399; }
$t109 = namespace\__loadI32($l0);
$t110 = namespace\__loadI64($l0 + 8);
$t111 = namespace\__loadI64($l0 + 16);
namespace\f442($t109, $t110, $t111);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l0 = ($l0 + 112) & 0xFFFFFFFF;
continue 1;
}
B399:
namespace\f150($l9, $l10, $l29);
namespace\__storeI6432(0 + 1299352, $l7);
$__bloodpdfEngineG0 = ($l8 + 352) & 0xFFFFFFFF;
}
}

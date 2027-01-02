<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F603 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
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
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 3168) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ((namespace\__loadI32($l0 + 3448)) + 1) & 0xFFFFFFFF;
if ((($l3 === 0))) { goto B25; }
if ((($l3 <= 9999))) { goto B30; }
namespace\__storeI3216($l0 + 3494, 257);
namespace\__storeF64($l0 + 3368, (namespace\__loadF64($l0 + 3376)));
goto B24;
B30:
$l4 = ($l0 + 2912) & 0xFFFFFFFF;
$t4 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64($l1 + 16));
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? $l1 : $t4;
$l8 = 0;
$t6 = namespace\__loadI64($l1 + 8);
$l9 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t6;
$l5 = (namespace\__loadI64($l0 + 2928));
$t8 = namespace\__loadI64($l0 + 2920);
$l6 = (int)(($l5 < -6917529027641081856));
if ((($l9 !== (($l6) ? (((($l5 >> 56) & 255)) & 31) : $t8)))) { goto B46; }
if ((($l9 === 0))) { goto B55; }
$t11 = namespace\__loadI32($l0 + 2912);
if (((namespace\f21($l7, ($l6) ? $l4 : $t11, ($l9 & 0xFFFFFFFF))))) { goto B46; }
B55:
$l8 = ((namespace\__loadI32($l0 + 3452)) + 1) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B45; }
B46:
$t16 = namespace\__loadI64($l0 + 2872);
$l10 = $l3;
$l11 = (int)(($t16 !== $l10));
if (($l11)) { goto B70; }
$l12 = ($l2 + 40) & 0xFFFFFFFF;
$l13 = ($l0 + 2392) & 0xFFFFFFFF;
$t18 = namespace\__loadI64($l0 + 2424);
$l5 = (\is_int($v64 = $t18 + 1) ? $v64 : namespace\__add64($t18, 1));
$l6 = ((namespace\__loadI32($l0 + 2416)) + 911) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B83; }
$l14 = (namespace\__loadI328U($l6));
$l6 = ($l6 + 920) & 0xFFFFFFFF;
if ((($l14 === 0))) { continue 1; }
break;
}
$t23 = namespace\__loadI328U($l0 + 3499);
$t25 = namespace\__loadF64((namespace\__loadI32($l0 + 2864)) + 864);
F604::run(($l2 + 1880) & 0xFFFFFFFF, $l13, ($l0 + 1640) & 0xFFFFFFFF, $l3, $l1, $t23, $t25, $l8);
goto B82;
B83:
$t26 = namespace\__loadI64($l0 + 2896);
$l14 = $l3 & 1;
$l5 = $l14;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B68; }
$l6 = ((namespace\__loadI32($l0 + 2888)) + ((($l14 * 928) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) === 0))) { goto B107; }
$l15 = (namespace\__loadI64($l6 + 592));
$t32 = namespace\__loadI64($l6 + 584);
$l16 = (int)(($l15 < -6917529027641081856));
if ((((($l16) ? (((($l15 >> 56) & 255)) & 31) : $t32) !== $l9))) { goto B107; }
if ((($l9 === 0))) { goto B119; }
$t35 = namespace\__loadI32($l6 + 576);
if (((namespace\f21(($l16) ? (($l6 + 576) & 0xFFFFFFFF) : $t35, $l7, ($l9 & 0xFFFFFFFF))))) { goto B107; }
B119:
namespace\__copy($__bloodpdfEngineM, ($l2 + 960) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 920);
F481::run(($l2 + 960) & 0xFFFFFFFF);
F605::run($l0, ($l2 + 960) & 0xFFFFFFFF);
goto B70;
B107:
$t38 = namespace\__loadI328U($l0 + 3499);
$t40 = namespace\__loadF64((namespace\__loadI32($l0 + 2864)) + 864);
F604::run(($l2 + 1880) & 0xFFFFFFFF, $l13, ($l0 + 1640) & 0xFFFFFFFF, $l3, $l1, $t38, $t40, $l8);
namespace\__copy($__bloodpdfEngineM, $l12, ($l2 + 1880) & 0xFFFFFFFF, 920);
F481::run($l12);
namespace\__storeI328($l2 + 32, 1);
$l9 = (namespace\__loadI64($l0 + 2896));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B69; }
$l6 = (namespace\__loadI32($l0 + 2888));
if ((((namespace\__loadI64($l0 + 2904)) !== 0))) { goto B145; }
namespace\__store24($l2 + 960, 0, $l9, $l6);
F606::run(($l2 + 960) & 0xFFFFFFFF, $l9, $l9);
$l6 = (namespace\__loadI32($l2 + 960));
$l5 = (namespace\__loadI64($l2 + 968));
namespace\__store24($l0 + 2888, (namespace\__loadI64($l2 + 976)), $l5, $l6);
B145:
$l6 = ($l6 + ((($l14 * 928) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) !== 1))) { goto B164; }
F607::run($l6);
B164:
namespace\__copy($__bloodpdfEngineM, $l6, ($l2 + 32) & 0xFFFFFFFF, 928);
B82:
F605::run($l0, ($l2 + 1880) & 0xFFFFFFFF);
B70:
namespace\__storeI32($l0 + 3448, $l3);
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l1 + 8)));
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 24, $l5);
if ((($l5 > 0))) { goto B184; }
if ((($l5 !== -5764607523034234880))) { goto B183; }
B184:
namespace\f115(($l2 + 8) & 0xFFFFFFFF);
B183:
if ((((namespace\__loadI64($l0 + 2928)) < 1))) { goto B192; }
namespace\f64($l4);
B192:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l2 + 8)));
namespace\__storeI32($l0 + 3452, $l8);
namespace\__storeI328($l0 + 3496, 0);
namespace\__storeI3216($l0 + 3493, 256);
namespace\__storeF64($l0 + 3368, (namespace\__loadF64($l0 + 3376)));
if (($l11)) { goto B210; }
$t63 = namespace\__loadI64($l0 + 2872);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN)))) { goto B209; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 2864)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 563)) !== 1))) { goto B210; }
namespace\__storeI32($l0 + 3480, 0);
B210:
$l5 = (namespace\__loadI64($l0 + 3280));
if ((($l5 === 0))) { goto B222; }
namespace\__storeI64($l0 + 3280, 0);
$l6 = (namespace\__loadI32($l0 + 3272));
namespace\__storeI64($l0 + 3272, 0);
$l9 = (namespace\__loadI64($l0 + 3288));
namespace\__storeI64($l0 + 3288, 0);
$t72 = namespace\__loadI32($l0 + 3448);
F608::run($l0, $l6, $l5, $t72, 1);
if ((($l9 === 0))) { goto B222; }
namespace\f80($l6);
B222:
$l9 = (namespace\__loadI64($l0 + 2944));
if ((($l9 === 0))) { goto B24; }
$l13 = (namespace\__loadI32($l0 + 2936));
$l5 = 0;
$l4 = ($l0 + 2936) & 0xFFFFFFFF;
namespace\__storeI64($l4, 0);
namespace\__storeI64($l4 + 8, 0);
$l10 = (namespace\__loadI64($l0 + 2952));
namespace\__storeI64($l4 + 16, 0);
$l1 = ($l13 + 128) & 0xFFFFFFFF;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l1 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l5))) { goto B258; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l18 = (namespace\__loadF64($l6));
$l14 = ($l6 + 136) & 0xFFFFFFFF;
$l6 = $l14;
if ((($l17 < $l18))) { continue 1; }
$l6 = $l14;
if ((($l18 != $l18))) { continue 1; }
break;
}
$l17 = (($l17 == $l18)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1]) : $l18;
continue 1;
B258:
break;
}
$l19 = (namespace\f440($l0)) + (0.5);
$l20 = 1.0E+18;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l13 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l5))) { goto B287; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((((namespace\__loadI328U($l6)) === 0))) { goto B294; }
$l18 = (namespace\__loadF64((($l6 + 128) & 0xFFFFFFFF))) - $l17;
if (((((int)(($l18 > (0.05)))) === 0))) { goto B294; }
$t88 = namespace\__loadF64((($l6 + 32) & 0xFFFFFFFF));
if (((($l18 + $t88) > $l19))) { goto B293; }
B294:
$l6 = ($l6 + 136) & 0xFFFFFFFF;
continue 1;
B293:
break;
}
if ((($l20 < $l18))) { continue 1; }
$l20 = (($l20 == $l18)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l20))[1]))))[1]) : $l18;
continue 1;
B287:
break;
}
$l8 = ($l0 + 2840) & 0xFFFFFFFF;
$l11 = ($l0 + 1944) & 0xFFFFFFFF;
$l19 = $l20 + (-0.05);
$l1 = ($l2 + 3040) & 0xFFFFFFFF;
$l7 = ($l2 + 2808) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32($l0 + 3448));
$l5 = $l9;
$l6 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B331; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 3032) & 0xFFFFFFFF, $l6, 136);
if ((($l10 !== 0))) { goto B335; }
F609::run(($l2 + 3032) & 0xFFFFFFFF);
B335:
namespace\__copy($__bloodpdfEngineM, ($l2 + 960) & 0xFFFFFFFF, ($l2 + 3032) & 0xFFFFFFFF, 136);
$l14 = (namespace\__loadI328U($l2 + 960));
namespace\__storeI328($l2 + 960, 0);
if ((($l14 === 0))) { goto B330; }
$l18 = (namespace\__loadF64($l2 + 1088));
namespace\__copy($__bloodpdfEngineM, ($l2 + 2920) & 0xFFFFFFFF, $l1, 112);
$l18 = $l18 - $l17;
if (((((int)(($l18 >= $l19))) === 0))) { goto B349; }
namespace\__copy($__bloodpdfEngineM, $l7, $l1, 112);
$l21 = (namespace\__loadF64($l2 + 1080));
F610::run(($l2 + 960) & 0xFFFFFFFF);
$l14 = (namespace\f69($l4, 136, 1286043915));
namespace\__storeI328($l14, 1);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1) & 0xFFFFFFFF, ($l2 + 2801) & 0xFFFFFFFF, 119);
namespace\__storeF64($l14 + 128, $l18 - $l20);
namespace\__storeF64($l14 + 120, $l21);
goto B329;
B349:
$l21 = (F611::run($l0));
$l22 = (namespace\__loadF64($l2 + 1080));
F610::run(($l2 + 960) & 0xFFFFFFFF);
$t102 = F443::run($l0);
$t103 = namespace\__loadF64($l0 + 3368);
$t104 = namespace\__loadF64($l2 + 2928);
F612::run(($l2 + 2920) & 0xFFFFFFFF, $l21 + $l22, ($l18 + ($t102 + $t103)) - $t104, $l11, $l8);
F613::run($l0, ($l2 + 2920) & 0xFFFFFFFF, $l3);
F614::run($l0, $l3, ($l2 + 2920) & 0xFFFFFFFF);
goto B329;
B331:
$l5 = (namespace\__loadI64(0 + 1299352));
$l15 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l5 & -4294967296));
F464::run($l13, ($l13) ? ((($l10 === 0)) ? $l9 : 0) : $l9, $l10);
namespace\__storeI6432(0 + 1299352, $l5);
goto B24;
B330:
F610::run(($l2 + 960) & 0xFFFFFFFF);
B329:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = ($l6 + 136) & 0xFFFFFFFF;
continue 1;
}
B209:
namespace\f48(1754789626, 150);
namespace\__trap();
B69:
namespace\f48(1754789626, 104);
namespace\__trap();
B68:
namespace\f48(1754789626, 71);
namespace\__trap();
B45:
namespace\f45(1754789626, 33);
namespace\__trap();
B25:
namespace\f45(1754789626, 1);
namespace\__trap();
B24:
$__bloodpdfEngineG0 = ($l2 + 3168) & 0xFFFFFFFF;
}
}

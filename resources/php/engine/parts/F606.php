<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F606 {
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
$l2 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ((namespace\__loadI32($l0 + 3224)) + 1) & 0xFFFFFFFF;
if ((($l3 === 0))) { goto B25; }
$l4 = ($l0 + 2688) & 0xFFFFFFFF;
$t2 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64($l1 + 16));
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? $l1 : $t2;
$l8 = 0;
$t4 = namespace\__loadI64($l1 + 8);
$l9 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t4;
$l5 = (namespace\__loadI64($l0 + 2704));
$t6 = namespace\__loadI64($l0 + 2696);
$l6 = (int)(($l5 < -6917529027641081856));
if ((($l9 !== (($l6) ? (((($l5 >> 56) & 255)) & 31) : $t6)))) { goto B38; }
if ((($l9 === 0))) { goto B47; }
$t9 = namespace\__loadI32($l0 + 2688);
if (((namespace\f21($l7, ($l6) ? $l4 : $t9, ($l9 & 0xFFFFFFFF))))) { goto B38; }
B47:
$l8 = ((namespace\__loadI32($l0 + 3228)) + 1) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B37; }
B38:
$t14 = namespace\__loadI64($l0 + 2648);
$l10 = $l3;
$l11 = (int)(($t14 !== $l10));
if (($l11)) { goto B62; }
$l12 = ($l2 + 32) & 0xFFFFFFFF;
$l13 = ($l0 + 2320) & 0xFFFFFFFF;
$t16 = namespace\__loadI64($l0 + 2352);
$l5 = (\is_int($v64 = $t16 + 1) ? $v64 : namespace\__add64($t16, 1));
$l6 = ((namespace\__loadI32($l0 + 2344)) + 911) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B75; }
$l14 = (namespace\__loadI328U($l6));
$l6 = ($l6 + 920) & 0xFFFFFFFF;
if ((($l14 === 0))) { continue 1; }
break;
}
$t21 = namespace\__loadI328U($l0 + 3274);
$t23 = namespace\__loadF64((namespace\__loadI32($l0 + 2640)) + 864);
F607::run(($l2 + 1872) & 0xFFFFFFFF, $l13, ($l0 + 1616) & 0xFFFFFFFF, $l3, $l1, $t21, $t23, $l8);
goto B74;
B75:
$t24 = namespace\__loadI64($l0 + 2672);
$l14 = $l3 & 1;
$l5 = $l14;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B60; }
$l6 = ((namespace\__loadI32($l0 + 2664)) + ((($l14 * 928) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) === 0))) { goto B99; }
$l15 = (namespace\__loadI64($l6 + 592));
$t30 = namespace\__loadI64($l6 + 584);
$l16 = (int)(($l15 < -6917529027641081856));
if ((((($l16) ? (((($l15 >> 56) & 255)) & 31) : $t30) !== $l9))) { goto B99; }
if ((($l9 === 0))) { goto B111; }
$t33 = namespace\__loadI32($l6 + 576);
if (((namespace\f21(($l16) ? (($l6 + 576) & 0xFFFFFFFF) : $t33, $l7, ($l9 & 0xFFFFFFFF))))) { goto B99; }
B111:
namespace\__copy($__bloodpdfEngineM, ($l2 + 952) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 920);
F511::run(($l2 + 952) & 0xFFFFFFFF);
F608::run($l0, ($l2 + 952) & 0xFFFFFFFF);
goto B62;
B99:
$t36 = namespace\__loadI328U($l0 + 3274);
$t38 = namespace\__loadF64((namespace\__loadI32($l0 + 2640)) + 864);
F607::run(($l2 + 1872) & 0xFFFFFFFF, $l13, ($l0 + 1616) & 0xFFFFFFFF, $l3, $l1, $t36, $t38, $l8);
namespace\__copy($__bloodpdfEngineM, $l12, ($l2 + 1872) & 0xFFFFFFFF, 920);
F511::run($l12);
namespace\__storeI328($l2 + 24, 1);
$l9 = (namespace\__loadI64($l0 + 2672));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B61; }
$l6 = (namespace\__loadI32($l0 + 2664));
if ((((namespace\__loadI64($l0 + 2680)) !== 0))) { goto B137; }
namespace\__store24($l2 + 952, 0, $l9, $l6);
F609::run(($l2 + 952) & 0xFFFFFFFF, $l9, $l9);
$l6 = (namespace\__loadI32($l2 + 952));
$l5 = (namespace\__loadI64($l2 + 960));
namespace\__store24($l0 + 2664, (namespace\__loadI64($l2 + 968)), $l5, $l6);
B137:
$l6 = ($l6 + ((($l14 * 928) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) !== 1))) { goto B156; }
F610::run($l6);
B156:
namespace\__copy($__bloodpdfEngineM, $l6, ($l2 + 24) & 0xFFFFFFFF, 928);
B74:
F608::run($l0, ($l2 + 1872) & 0xFFFFFFFF);
B62:
namespace\__storeI32($l0 + 3224, $l3);
namespace\__storeI64($l2, (namespace\__loadI64($l1)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1 + 8)));
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 16, $l5);
if ((($l5 > 0))) { goto B176; }
if ((($l5 !== -5764607523034234880))) { goto B175; }
B176:
namespace\f73($l2);
B175:
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B184; }
namespace\f64($l4);
B184:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
namespace\__storeI328($l0 + 3269, 0);
namespace\__storeI32($l0 + 3228, $l8);
namespace\__storeI3216($l0 + 3270, 1);
namespace\__storeF64($l0 + 3144, (namespace\__loadF64($l0 + 3152)));
if (($l11)) { goto B202; }
$t61 = namespace\__loadI64($l0 + 2648);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN)))) { goto B201; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 563) & 0xFFFFFFFF))) !== 1))) { goto B202; }
namespace\__storeI32($l0 + 3256, 0);
B202:
$l5 = (namespace\__loadI64($l0 + 3056));
if ((($l5 === 0))) { goto B214; }
namespace\__storeI64($l0 + 3056, 0);
$l6 = (namespace\__loadI32($l0 + 3048));
namespace\__storeI64($l0 + 3048, 0);
$l9 = (namespace\__loadI64($l0 + 3064));
namespace\__storeI64($l0 + 3064, 0);
$t70 = namespace\__loadI32($l0 + 3224);
F611::run($l0, $l6, $l5, $t70, 1);
if ((($l9 === 0))) { goto B214; }
namespace\f85($l6);
B214:
$l9 = (namespace\__loadI64($l0 + 2720));
if ((($l9 === 0))) { goto B24; }
$l13 = (namespace\__loadI32($l0 + 2712));
$l5 = 0;
$l3 = ($l0 + 2712) & 0xFFFFFFFF;
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 8, 0);
$l10 = (namespace\__loadI64($l0 + 2728));
namespace\__storeI64($l3 + 16, 0);
$l1 = ($l13 + 120) & 0xFFFFFFFF;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l1 + (((($l5 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l5))) { goto B250; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l18 = (namespace\__loadF64($l6));
$l14 = ($l6 + 128) & 0xFFFFFFFF;
$l6 = $l14;
if ((($l17 < $l18))) { continue 1; }
$l6 = $l14;
if ((($l18 != $l18))) { continue 1; }
break;
}
$l17 = (($l17 == $l18)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1]) : $l18;
continue 1;
B250:
break;
}
$l19 = (namespace\f482($l0)) + (0.5);
$l20 = 1.0E+18;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l13 + (((($l5 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l5))) { goto B279; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((((namespace\__loadI328U($l6)) === 0))) { goto B286; }
$l18 = (namespace\__loadF64((($l6 + 120) & 0xFFFFFFFF))) - $l17;
if (((((int)(($l18 > (0.05)))) === 0))) { goto B286; }
$t86 = namespace\__loadF64((($l6 + 32) & 0xFFFFFFFF));
if (((($l18 + $t86) > $l19))) { goto B285; }
B286:
$l6 = ($l6 + 128) & 0xFFFFFFFF;
continue 1;
B285:
break;
}
if ((($l20 < $l18))) { continue 1; }
$l20 = (($l20 == $l18)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l20))[1]))))[1]) : $l18;
continue 1;
B279:
break;
}
$l8 = ($l0 + 2616) & 0xFFFFFFFF;
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
$l19 = $l20 + (-0.05);
$l1 = ($l2 + 3016) & 0xFFFFFFFF;
$l7 = ($l2 + 2800) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l0 + 3224));
$l5 = $l9;
$l6 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B323; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 3008) & 0xFFFFFFFF, $l6, 128);
if ((($l10 !== 0))) { goto B327; }
F612::run(($l2 + 3008) & 0xFFFFFFFF);
B327:
namespace\__copy($__bloodpdfEngineM, ($l2 + 952) & 0xFFFFFFFF, ($l2 + 3008) & 0xFFFFFFFF, 128);
$l14 = (namespace\__loadI328U($l2 + 952));
namespace\__storeI328($l2 + 952, 0);
if ((($l14 === 0))) { goto B322; }
$l18 = (namespace\__loadF64($l2 + 1072));
namespace\__copy($__bloodpdfEngineM, ($l2 + 2904) & 0xFFFFFFFF, $l1, 104);
$l18 = $l18 - $l17;
if (((((int)(($l18 >= $l19))) === 0))) { goto B341; }
namespace\__copy($__bloodpdfEngineM, $l7, $l1, 104);
$l21 = (namespace\__loadF64($l2 + 1064));
F613::run(($l2 + 952) & 0xFFFFFFFF);
$l14 = (F68::run($l3, 128, 1286043915));
namespace\__storeI328($l14, 1);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1) & 0xFFFFFFFF, ($l2 + 2793) & 0xFFFFFFFF, 111);
namespace\__storeF64($l14 + 120, $l18 - $l20);
namespace\__storeF64($l14 + 112, $l21);
goto B321;
B341:
$l21 = (F614::run($l0));
$l22 = (namespace\__loadF64($l2 + 1064));
F613::run(($l2 + 952) & 0xFFFFFFFF);
$t100 = F476::run($l0);
$t101 = namespace\__loadF64($l0 + 3144);
$t102 = namespace\__loadF64($l2 + 2912);
F615::run(($l2 + 2904) & 0xFFFFFFFF, $l21 + $l22, ($l18 + ($t100 + $t101)) - $t102, $l11, $l8);
F616::run($l0, ($l2 + 2904) & 0xFFFFFFFF, $l4);
F617::run($l0, $l4, ($l2 + 2904) & 0xFFFFFFFF);
goto B321;
B323:
$l5 = (namespace\__loadI64(0 + 1298840));
$l15 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l5 & -4294967296));
F494::run($l13, ($l13) ? ((($l10 === 0)) ? $l9 : 0) : $l9, $l10);
namespace\__storeI6432(0 + 1298840, $l5);
goto B24;
B322:
F613::run(($l2 + 952) & 0xFFFFFFFF);
B321:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = ($l6 + 128) & 0xFFFFFFFF;
continue 1;
}
B201:
namespace\f48(1754789626, 128);
namespace\__trap();
B61:
namespace\f48(1754789626, 82);
namespace\__trap();
B60:
namespace\f48(1754789626, 49);
namespace\__trap();
B37:
namespace\f45(1754789626, 11);
namespace\__trap();
B25:
namespace\f45(1754789626, 1);
namespace\__trap();
B24:
$__bloodpdfEngineG0 = ($l2 + 3136) & 0xFFFFFFFF;
}
}

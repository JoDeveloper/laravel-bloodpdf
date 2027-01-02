<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F685 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l9 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = namespace\__loadI64($l0 + 1592);
$l10 = (namespace\__loadI32($l1 + 84));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B23; }
$t3 = namespace\__loadI64($l0 + 2328);
$l11 = (namespace\__loadI32($l1 + 88));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B22; }
$l11 = ((namespace\__loadI32($l0 + 2320)) + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l11 + 80));
$l13 = (namespace\__loadF64($l11 + 48));
$l14 = 0.0;
$l15 = ((namespace\__loadI32($l0 + 1584)) + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI328U($l15 + 3109)) & 1;
if ((($l10 === 0))) { goto B41; }
$t12 = namespace\__loadF64($l11 + 64);
$t13 = namespace\__loadF64($l11 + 32);
$l14 = $t12 + $t13;
B41:
$l12 = ($l10) ? ($l13 + $l12) : (0.0);
$l5 = ($l5 - $l4) + (($l8 & 1) ? (0.0) : $l12);
if (((((int)(($l5 > (0.0)))) === 0))) { goto B18; }
$t15 = namespace\__loadI64($l0 + 2872);
$l16 = $l3;
if ((!(($l16 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B21; }
$l11 = ((namespace\__loadI32($l0 + 2864)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadF64($l11 + 816));
$l17 = (namespace\__loadF64($l11 + 808));
$l18 = ($l0 + 2192) & 0xFFFFFFFF;
$t20 = namespace\__loadI32($l0 + 2840);
$l19 = (namespace\__loadI64($l0 + 2848));
F446::run(($l9 + 336) & 0xFFFFFFFF, $l1, $l18, (($l19 === 0)) ? 1299584 : $t20, $l19);
$l20 = (namespace\__loadF64($l1 + 16));
namespace\__storeF64($l9 + 320, $l20);
$l2 = $l2 + $l17;
$t23 = namespace\__loadF64($l1);
namespace\__storeF64($l9 + 304, $l2 + $t23);
$l4 = $l4 + $l13;
namespace\__storeF64($l9 + 312, $l4);
$l17 = $l14 + $l4;
$t24 = namespace\__loadF64($l9 + 336);
$l13 = $l2 + $t24;
namespace\__storeF64($l9 + 328, $l5);
$l4 = 0.0;
$l14 = ($l5 - $l14) - $l12;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B84; }
$l4 = $l14;
if ((($l14 != (0.0)))) { goto B84; }
$l4 = 0.0;
B84:
$l21 = ($l0 + 1328) & 0xFFFFFFFF;
$l22 = ($l0 + 2840) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 296, $l4);
$l4 = (namespace\__loadF64($l9 + 352));
namespace\__storeF64($l9 + 288, $l4);
namespace\__storeF64($l9 + 280, $l17);
namespace\__storeF64($l9 + 272, $l13);
if ((((namespace\__loadI328U($l15 + 3062)) !== 1))) { goto B19; }
$t30 = namespace\__loadI64($l11 + 600);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B19; }
F683::run(($l9 + 248) & 0xFFFFFFFF, $l0, $l3, $l6);
$l15 = ((namespace\__loadI32($l9 + 248)) + 106) & 0xFFFFFFFF;
$l14 = 0.0;
$l6 = 0;
$l19 = (namespace\__loadI64($l9 + 256));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ($l15 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l10;
if ((($l19 === $l6))) { goto B117; }
$l10 = ($l11 + 112) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (((((((namespace\__loadI328U($l11)) + 4294967289) & 0xFFFFFFFF) & 255) > 3))) { continue 1; }
break;
}
$l11 = ($l11 + 4294967190) & 0xFFFFFFFF;
$t37 = namespace\__loadF64($l11);
$t38 = namespace\__loadF64($l11 + 16);
$l5 = (($t37 + $t38) - $l13) - $l4;
if ((($l14 > $l5))) { continue 1; }
if ((($l5 != $l5))) { continue 1; }
$l14 = (($l14 == $l5)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1]) : $l5;
continue 1;
B117:
break;
}
namespace\__storeF64($l9 + 288, $l14 + $l4);
namespace\__storeF64($l9 + 320, $l14 + $l20);
F661::run(($l9 + 136) & 0xFFFFFFFF, $l1, ($l9 + 304) & 0xFFFFFFFF, ($l9 + 272) & 0xFFFFFFFF, $l7, $l8, ($l9 + 248) & 0xFFFFFFFF, $l21, $l18, $l22);
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B20; }
$l11 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B152; }
namespace\__store24($l9 + 336, 0, $l6, $l11);
F619::run(($l9 + 336) & 0xFFFFFFFF, $l6, $l6, 1654303175);
$l11 = (namespace\__loadI32($l9 + 336));
$l6 = (namespace\__loadI64($l9 + 344));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l9 + 352)), $l6, $l11);
B152:
namespace\f439(((($l11 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l9 + 136) & 0xFFFFFFFF);
goto B18;
B23:
namespace\f48(827151587, 1);
namespace\__trap();
B22:
namespace\f48(827151587, 10);
namespace\__trap();
B21:
namespace\f48(827151587, 63);
namespace\__trap();
B20:
namespace\f48(827151587, 204);
namespace\__trap();
B19:
namespace\__zero24($l9 + 112);
F661::run($l9, $l1, ($l9 + 304) & 0xFFFFFFFF, ($l9 + 272) & 0xFFFFFFFF, $l7, $l8, ($l9 + 112) & 0xFFFFFFFF, $l21, $l18, $l22);
namespace\__storeI328($l9 + 107, (namespace\__loadI328U($l9 + 107)) & 191);
$l19 = (namespace\__loadI64($l0 + 2872));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B17; }
$l11 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B198; }
namespace\__store24($l9 + 336, 0, $l19, $l11);
F619::run(($l9 + 336) & 0xFFFFFFFF, $l19, $l19, 1654303175);
$l11 = (namespace\__loadI32($l9 + 336));
$l19 = (namespace\__loadI64($l9 + 344));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l9 + 352)), $l19, $l11);
B198:
F796::run(((($l11 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l6, $l9);
B18:
$__bloodpdfEngineG0 = ($l9 + 368) & 0xFFFFFFFF;
return;
B17:
namespace\f48(827151587, 236);
namespace\__trap();
}
}

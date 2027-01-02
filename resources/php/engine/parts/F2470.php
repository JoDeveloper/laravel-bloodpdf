<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2470 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l8 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
if (((($l4 & 1) === 0))) { goto B20; }
$l9 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if (((($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B19; }
B20:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B27; }
namespace\__storeI64($l8 + 400, 0);
namespace\__storeI32($l8 + 388, 0);
$l10 = $l4 & 1;
namespace\__storeI64($l8 + 392, ($l10) ? 2 : 1);
namespace\__storeI32($l8 + 384, ($l10) ? 1062038 : 1061992);
$l11 = ($l1 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l10) ? 16 : 8;
$l13 = (namespace\__loadF64((($l11 + $l12) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64($l11));
namespace\f180($l0, ($l8 + 384) & 0xFFFFFFFF);
F2471::run(($l8 + 216) & 0xFFFFFFFF, $l3, $l14, $l13);
$l15 = (namespace\__loadI64($l8 + 232));
namespace\__storeI64($l8 + 376, $l15);
namespace\__storeI64($l8 + 368, (namespace\__loadI64($l8 + 224)));
namespace\__storeI64($l8 + 360, (namespace\__loadI64($l8 + 216)));
namespace\f180($l0, ($l8 + 360) & 0xFFFFFFFF);
if ((($l15 < 1))) { goto B51; }
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
B51:
$t9 = namespace\__loadI32($l5);
$l15 = (namespace\__loadI64($l5 + 16));
$l16 = (int)(($l15 < -6917529027641081856));
$l11 = ($l16) ? $l5 : $t9;
$t11 = namespace\__loadI64($l5 + 8);
$l17 = namespace\__add64((($l16) ? (((($l15 >> 56) & 255)) & 31) : $t11), -5);
$l7 = $l7 & 1;
$l18 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l18))) { goto B71; }
if ((($l10 === 0))) { goto B75; }
$l15 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B74; }
namespace\f45(464204333, 43);
namespace\__trap();
B75:
$l15 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
B74:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B70; }
$l5 = ($l1 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l19 = (namespace\__loadF64($l5));
$l20 = (namespace\__loadF64((($l5 + $l12) & 0xFFFFFFFF)));
if ((((1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B96; }
$t19 = ($l17 & 0xFFFFFFFF);
if ($t19 === 0) { goto B99; } elseif ($t19 === 1) { goto B100; } else { goto B99; }
B100:
if ((((namespace\f21($l11, 1059021, 6)) === 0))) { goto B104; }
if (((namespace\f21($l11, 1058357, 6)))) { goto B96; }
if ((($l10 === 0))) { goto B94; }
goto B69;
B104:
namespace\__store24($l8 + 552, 0, 2, 1062038);
$l14 = ($l14 + $l19) * (0.5);
F2471::run(($l8 + 144) & 0xFFFFFFFF, $l3, $l14, $l13);
namespace\__storeI64($l8 + 352, (namespace\__loadI64($l8 + 160)));
namespace\__storeI64($l8 + 344, (namespace\__loadI64($l8 + 152)));
namespace\__storeI64($l8 + 336, (namespace\__loadI64($l8 + 144)));
namespace\f184(($l8 + 336) & 0xFFFFFFFF, ($l8 + 552) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 352)) < 1))) { goto B128; }
namespace\f64(($l8 + 336) & 0xFFFFFFFF);
B128:
namespace\f179(($l8 + 552) & 0xFFFFFFFF, 1062038, 2, 928408667);
F2471::run(($l8 + 120) & 0xFFFFFFFF, $l3, $l14, $l20);
namespace\__storeI64($l8 + 328, (namespace\__loadI64($l8 + 136)));
namespace\__storeI64($l8 + 320, (namespace\__loadI64($l8 + 128)));
namespace\__storeI64($l8 + 312, (namespace\__loadI64($l8 + 120)));
namespace\f184(($l8 + 312) & 0xFFFFFFFF, ($l8 + 552) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 328)) < 1))) { goto B143; }
namespace\f64(($l8 + 312) & 0xFFFFFFFF);
B143:
namespace\f179(($l8 + 552) & 0xFFFFFFFF, 1062038, 2, 928408667);
namespace\f180($l0, ($l8 + 552) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 568)) < 1))) { goto B67; }
namespace\f64(($l8 + 552) & 0xFFFFFFFF);
goto B67;
B99:
if ((((namespace\f21($l11, 1053899, 5)) === 0))) { goto B95; }
B96:
if ((($l7 === 0))) { goto B93; }
$l21 = namespace\__fdiv(($l19 - $l14), (3.0));
$t40 = F2472::run($l1, $l2, $l9, $l4);
F2471::run(($l8 + 48) & 0xFFFFFFFF, $l3, $l14 + $l21, $l13 + ($l21 * $t40));
namespace\__storeI64($l8 + 496, (namespace\__loadI64($l8 + 64)));
namespace\__storeI64($l8 + 488, (namespace\__loadI64($l8 + 56)));
namespace\__storeI64($l8 + 480, (namespace\__loadI64($l8 + 48)));
$t44 = F2472::run($l1, $l2, $l15, $l4);
F2471::run(($l8 + 24) & 0xFFFFFFFF, $l3, $l19 - $l21, $l20 - ($l21 * $t44));
namespace\__store24($l8 + 432, 0, 2, 1066291);
namespace\__storeI64($l8 + 472, (namespace\__loadI64($l8 + 40)));
namespace\__storeI64($l8 + 464, (namespace\__loadI64($l8 + 32)));
namespace\__storeI64($l8 + 456, (namespace\__loadI64($l8 + 24)));
namespace\f184(($l8 + 480) & 0xFFFFFFFF, ($l8 + 432) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 496)) < 1))) { goto B185; }
namespace\f64(($l8 + 480) & 0xFFFFFFFF);
B185:
namespace\f179(($l8 + 432) & 0xFFFFFFFF, 1094853, 1, 928408667);
namespace\f184(($l8 + 456) & 0xFFFFFFFF, ($l8 + 432) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 472)) < 1))) { goto B193; }
namespace\f64(($l8 + 456) & 0xFFFFFFFF);
B193:
namespace\f179(($l8 + 432) & 0xFFFFFFFF, 1094853, 1, 928408667);
namespace\f180($l0, ($l8 + 432) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 448)) < 1))) { goto B67; }
namespace\f64(($l8 + 432) & 0xFFFFFFFF);
goto B67;
B95:
if ((($l10 === 0))) { goto B69; }
B94:
F2471::run(($l8 + 192) & 0xFFFFFFFF, $l3, $l19, $l13);
$l9 = (namespace\__loadI64($l8 + 208));
$l22 = (namespace\__loadI64($l8 + 200));
$l5 = (namespace\__loadI32($l8 + 196));
$l16 = (namespace\__loadI32($l8 + 192));
goto B68;
B93:
if (((((int)(($l6 > (0.0)))) === 0))) { goto B221; }
namespace\__store24($l8 + 408, 0, 2, 1066291);
$l21 = $l6 * ($l19 - $l14);
F2471::run(($l8 + 96) & 0xFFFFFFFF, $l3, $l14 + $l21, $l13);
namespace\__storeI64($l8 + 304, (namespace\__loadI64($l8 + 112)));
namespace\__storeI64($l8 + 296, (namespace\__loadI64($l8 + 104)));
namespace\__storeI64($l8 + 288, (namespace\__loadI64($l8 + 96)));
namespace\f184(($l8 + 288) & 0xFFFFFFFF, ($l8 + 408) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 304)) < 1))) { goto B237; }
namespace\f64(($l8 + 288) & 0xFFFFFFFF);
B237:
namespace\f179(($l8 + 408) & 0xFFFFFFFF, 1094853, 1, 928408667);
F2471::run(($l8 + 72) & 0xFFFFFFFF, $l3, $l19 - $l21, $l20);
namespace\__storeI64($l8 + 280, (namespace\__loadI64($l8 + 88)));
namespace\__storeI64($l8 + 272, (namespace\__loadI64($l8 + 80)));
namespace\__storeI64($l8 + 264, (namespace\__loadI64($l8 + 72)));
namespace\f184(($l8 + 264) & 0xFFFFFFFF, ($l8 + 408) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 280)) < 1))) { goto B252; }
namespace\f64(($l8 + 264) & 0xFFFFFFFF);
B252:
namespace\f179(($l8 + 408) & 0xFFFFFFFF, 1094853, 1, 928408667);
namespace\f180($l0, ($l8 + 408) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 424)) < 1))) { goto B67; }
namespace\f64(($l8 + 408) & 0xFFFFFFFF);
goto B67;
B221:
namespace\f180($l0, 1246856);
goto B67;
B71:
$__bloodpdfEngineG0 = ($l8 + 576) & 0xFFFFFFFF;
return;
B70:
namespace\f48(464204333, 50);
namespace\__trap();
B69:
F2471::run(($l8 + 168) & 0xFFFFFFFF, $l3, $l14, $l20);
$l9 = (namespace\__loadI64($l8 + 184));
$l22 = (namespace\__loadI64($l8 + 176));
$l5 = (namespace\__loadI32($l8 + 172));
$l16 = (namespace\__loadI32($l8 + 168));
B68:
namespace\__storeI32($l8 + 528, $l16);
namespace\__store24($l8 + 504, 0, 2, 1062038);
namespace\__storeI32($l8 + 532, $l5);
namespace\__storeI64($l8 + 536, $l22);
namespace\__storeI64($l8 + 544, $l9);
namespace\f184(($l8 + 528) & 0xFFFFFFFF, ($l8 + 504) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 544)) < 1))) { goto B294; }
namespace\f64(($l8 + 528) & 0xFFFFFFFF);
B294:
namespace\f179(($l8 + 504) & 0xFFFFFFFF, 1062038, 2, 928408667);
namespace\f180($l0, ($l8 + 504) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 520)) < 1))) { goto B67; }
namespace\f64(($l8 + 504) & 0xFFFFFFFF);
B67:
F2471::run($l8, $l3, $l19, $l20);
$l9 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l8 + 256, $l9);
namespace\__storeI64($l8 + 248, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l8 + 240, (namespace\__loadI64($l8)));
namespace\f180($l0, ($l8 + 240) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B316; }
namespace\f64(($l8 + 240) & 0xFFFFFFFF);
B316:
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l13 = $l20;
$l14 = $l19;
$l9 = $l15;
continue 1;
}
B27:
namespace\f48(464204333, 9);
namespace\__trap();
B19:
namespace\f45(464204333, 3);
namespace\__trap();
}
}

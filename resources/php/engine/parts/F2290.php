<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2290 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI32($l1 + 240);
$t1 = namespace\__loadI64($l1 + 248);
$t2 = namespace\__loadI64($l1 + 256);
namespace\f344($t0, $t1, $t2);
namespace\__zero24($l1 + 240);
$t3 = namespace\__loadI32($l0 + 512);
$t4 = namespace\__loadI64($l0 + 520);
$t5 = namespace\__loadI64($l0 + 528);
namespace\f344($t3, $t4, $t5);
namespace\__zero24($l0 + 512);
$l4 = (namespace\__loadI64($l1 + 144));
namespace\__storeI64($l1 + 144, 0);
$l5 = (namespace\__loadI64($l1 + 152));
namespace\__storeI64($l1 + 152, 0);
$l6 = (namespace\__loadI64($l1 + 160));
namespace\__storeI64($l1 + 160, 0);
namespace\__storeI64($l3 + 24, $l6);
namespace\__storeI64($l3 + 16, $l5);
namespace\__storeI64($l3 + 8, $l4);
$l7 = ($l0 + 272) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 288)) === 0))) { goto B42; }
namespace\f85((namespace\__loadI6432U($l7)));
B42:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 8)));
$l4 = (namespace\__loadI64($l1 + 168));
namespace\__storeI64($l1 + 168, 0);
$l5 = (namespace\__loadI64($l1 + 176));
namespace\__storeI64($l1 + 176, 0);
$l6 = (namespace\__loadI64($l1 + 184));
namespace\__storeI64($l1 + 184, 0);
namespace\__storeI64($l3 + 24, $l6);
namespace\__storeI64($l3 + 16, $l5);
namespace\__storeI64($l3 + 8, $l4);
$l8 = ($l0 + 344) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 360)) === 0))) { goto B68; }
namespace\f85((namespace\__loadI6432U($l8)));
B68:
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l8, (namespace\__loadI64($l3 + 8)));
$l4 = (namespace\__loadI64($l1 + 216));
namespace\__storeI64($l1 + 216, 0);
$l5 = (namespace\__loadI64($l1 + 224));
namespace\__storeI64($l1 + 224, 0);
$l6 = (namespace\__loadI64($l1 + 232));
namespace\__storeI64($l1 + 232, 0);
namespace\__storeI64($l3 + 24, $l6);
namespace\__storeI64($l3 + 16, $l5);
namespace\__storeI64($l3 + 8, $l4);
$t27 = namespace\__loadI32($l0 + 392);
$t28 = namespace\__loadI64($l0 + 400);
$t29 = namespace\__loadI64($l0 + 408);
namespace\f344($t27, $t28, $t29);
namespace\__storeI64($l0 + 408, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l0 + 400, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l0 + 392, (namespace\__loadI64($l3 + 8)));
namespace\__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, $l1, 144);
namespace\__fill($__bloodpdfEngineM, $l1, 0, 144);
F2279::run($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 144);
if ((((namespace\__loadI64($l0 + 496)) === 0))) { goto B107; }
namespace\__storeI64($l0 + 496, 0);
B107:
$l9 = (namespace\__loadI32($l2 + 24));
$l6 = $l9;
if ((((namespace\__loadI328U($l0 + 798)) !== 1))) { goto B123; }
$t38 = namespace\__loadI32($l0 + 780);
if ((($l9 === $t38))) { goto B122; }
B123:
$l5 = (namespace\__loadI64($l2));
namespace\__storeI64($l0 + 536, $l5);
$l7 = (namespace\__loadI32($l0 + 768));
$t42 = namespace\__loadI32($l0 + 764);
$l8 = ($l7 + $t42) & 0xFFFFFFFF;
if ((($l8 < $l7))) { goto B120; }
namespace\__storeI32($l0 + 764, 0);
namespace\__storeI32($l0 + 768, $l8);
$l4 = (namespace\__loadI64($l0 + 280));
goto B121;
B122:
$l8 = 0;
$l4 = (namespace\__loadI64($l0 + 280));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B147; }
$l10 = (namespace\__loadI32($l7));
$l7 = ((($l10 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (namespace\__loadI32($l7));
if ((($l7 === 4294967295))) { goto B147; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B147; }
$l7 = ($l10 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) !== 1))) { goto B164; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B119; }
B164:
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B147:
$l7 = (namespace\__loadI32($l0 + 788));
$l8 = ($l7 + $l8) & 0xFFFFFFFF;
if ((($l8 < $l7))) { goto B118; }
namespace\__storeI32($l0 + 784, 0);
namespace\__storeI32($l0 + 788, $l8);
$l5 = (namespace\__loadI64($l2));
B121:
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B187; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B190; }
namespace\__storeI64($l0 + 280, $l5);
$l4 = $l5;
B190:
$t59 = namespace\__loadI64($l0 + 304);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t59 ^ \PHP_INT_MIN)))) { goto B196; }
namespace\__storeI64($l0 + 304, $l5);
B196:
$t61 = namespace\__loadI64($l0 + 328);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN)))) { goto B187; }
namespace\__storeI64($l0 + 328, $l5);
B187:
$l5 = (namespace\__loadI64($l2 + 8));
$t64 = namespace\__loadI64($l0 + 352);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B207; }
namespace\__storeI64($l0 + 352, $l5);
B207:
$l11 = (namespace\__loadI64($l2 + 16));
$l12 = (namespace\__loadI64($l1 + 208));
$t68 = namespace\__loadI64($l1 + 200);
$l7 = (int)(($l12 < -6917529027641081856));
$l13 = ($l7) ? (((($l12 >> 56) & 255)) & 31) : $t68;
$l5 = ((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l11 : $l13;
namespace\f97(($l3 + 152) & 0xFFFFFFFF, (((4096 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : 4096);
$l1 = ($l1 + 192) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B227; }
$t70 = namespace\__loadI32($l1);
$l7 = ($l7) ? $l1 : $t70;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B232; }
$t72 = namespace\__loadI328S((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t72 >= 0x80000000 ? $t72 - 0x100000000 : $t72) <= namespace\__s32(4294967231)))) { goto B117; }
B232:
namespace\f98(($l3 + 152) & 0xFFFFFFFF, $l7, $l5);
if ((($l12 >= 1))) { goto B226; }
goto B225;
B227:
if ((($l12 < 1))) { goto B225; }
B226:
namespace\f64($l1);
B225:
namespace\__zero24($l1);
$l1 = ($l0 + 368) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 384)) === 0))) { goto B253; }
namespace\f85((namespace\__loadI6432U($l1)));
B253:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 168)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 160)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 152)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B266; }
$l1 = (namespace\__loadI32($l0 + 272));
if ((((namespace\__loadI64($l0 + 288)) !== 0))) { goto B271; }
namespace\__store24($l3 + 8, 0, $l4, $l1);
F665::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1784594881);
$l1 = (namespace\__loadI32($l3 + 8));
$l4 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l3 + 24)), $l4, $l1);
B271:
namespace\__storeI32((((($l1 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), 4294967295);
$l4 = (namespace\__loadI64($l0 + 304));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B116; }
$l1 = (namespace\__loadI32($l0 + 296));
if ((((namespace\__loadI64($l0 + 312)) !== 0))) { goto B297; }
namespace\__store24($l3 + 8, 0, $l4, $l1);
F527::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1784594881);
$l1 = (namespace\__loadI32($l3 + 8));
$l4 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 296, (namespace\__loadI64($l3 + 24)), $l4, $l1);
B297:
namespace\__storeI32((($l1 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 4294967295);
B266:
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
return;
B120:
namespace\f45(892297440, 134);
namespace\__trap();
B119:
namespace\f45(892297440, 96);
namespace\__trap();
B118:
namespace\f45(892297440, 116);
namespace\__trap();
B117:
namespace\f52(892297440, 213);
namespace\__trap();
B116:
namespace\f48(892297440, 244);
namespace\__trap();
}
}

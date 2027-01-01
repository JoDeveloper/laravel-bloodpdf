<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1110 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__bloodpdfEngineG0 - 1136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 3256));
if ((($l4 === 0))) { goto B21; }
$l5 = (namespace\__loadI64($l0 + 3184));
$t3 = namespace\__loadI64($l0 + 3208);
if (((($l5 | $t3) === 0))) { goto B26; }
$l6 = (namespace\__loadI32($l0 + 3248));
$l7 = ($l0 + 3248) & 0xFFFFFFFF;
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
$l8 = (namespace\__loadI64($l0 + 3264));
namespace\__storeI64($l7 + 16, 0);
$l9 = (namespace\__loadI32($l0 + 3176));
$l10 = ($l0 + 3176) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 8, 0);
$l11 = (namespace\__loadI64($l0 + 3192));
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l10, 0);
namespace\__storeI64($l3 + 1112, 0);
namespace\__storeI64($l3 + 1120, 0);
namespace\__storeI64($l3 + 1128, 0);
$l12 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l13 = ($l6 + 4294967248) & 0xFFFFFFFF;
$l14 = ($l3 + 1040) & 0xFFFFFFFF;
$l15 = ((($l3 + 976) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l5))) { goto B60; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 840) & 0xFFFFFFFF, ($l9 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
if ((($l11 !== 0))) { goto B64; }
F487::run(($l3 + 840) & 0xFFFFFFFF);
B64:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
namespace\__copy($__bloodpdfEngineM, ($l3 + 976) & 0xFFFFFFFF, ($l3 + 840) & 0xFFFFFFFF, 136);
$l17 = (namespace\__loadI32($l3 + 1104));
if ((($l17 === 0))) { goto B58; }
$l18 = $l12;
$l7 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
if ((($l18 === 0))) { goto B58; }
$l19 = ($l7 + 48) & 0xFFFFFFFF;
$l20 = ($l7 + 48) & 0xFFFFFFFF;
$l7 = $l20;
if ((((namespace\__loadI32($l19)) !== $l17))) { continue 1; }
break;
}
namespace\__storeI64($l3 + 832, (namespace\__loadI64($l20 + 32)));
namespace\__storeI64($l3 + 824, (namespace\__loadI64($l20 + 24)));
namespace\__storeI64($l3 + 816, (namespace\__loadI64($l20 + 16)));
namespace\__storeI64($l3 + 808, (namespace\__loadI64($l20 + 8)));
$l19 = (namespace\__loadI328U((($l20 + 40) & 0xFFFFFFFF)));
$l7 = (namespace\__loadI32($l3 + 1096));
if ((((namespace\__loadI328U($l3 + 1108)) === 0))) { goto B103; }
$t24 = namespace\__loadI64($l0 + 1624);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B59; }
$t26 = namespace\__loadI32($l3 + 1100);
$t28 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t29 = namespace\__loadI328U($l3 + 1109);
$t30 = namespace\__loadF64($l3 + 1064);
$t31 = namespace\__loadF64($l3 + 1072);
$t32 = namespace\__loadF64($l3 + 1080);
$t33 = namespace\__loadF64($l3 + 1088);
F1111::run(($l3 + 704) & 0xFFFFFFFF, $l0, $l1, $t26, $t28, $l14, ($l3 + 808) & 0xFFFFFFFF, $l15, $l19, $t29, $t30, $t31, $t32, $t33);
goto B102;
B103:
$t34 = namespace\__loadI32($l2);
$l18 = (namespace\__loadI64($l2 + 8));
$t36 = namespace\__loadI328U($l3 + 1109);
$t37 = namespace\__loadF64($l3 + 1064);
$t38 = namespace\__loadF64($l3 + 1072);
$t39 = namespace\__loadF64($l3 + 1080);
$t40 = namespace\__loadF64($l3 + 1088);
F1112::run(($l3 + 704) & 0xFFFFFFFF, $l0, $l1, $l7, ($l3 + 808) & 0xFFFFFFFF, $l15, (($l18 === 0)) ? 1298688 : $t34, $l18, $l19, $t36, $t37, $t38, $t39, $t40);
B102:
F171::run(($l3 + 976) & 0xFFFFFFFF);
namespace\f113($l2, ($l3 + 704) & 0xFFFFFFFF);
continue 1;
B60:
$l18 = (namespace\__loadI64(0 + 1298456));
$l16 = $l18 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l18 & -4294967296));
F320::run($l9, ($l9) ? ((($l11 === 0)) ? $l5 : 0) : $l5, $l11);
namespace\__storeI6432(0 + 1298456, $l18);
$l16 = (namespace\__loadI64($l3 + 1128));
$l5 = (namespace\__loadI64($l3 + 1120));
$l18 = $l5;
$l19 = (namespace\__loadI32($l3 + 1112));
$l7 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B149; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 568) & 0xFFFFFFFF, $l7, 136);
F485::run($l10, ($l3 + 568) & 0xFFFFFFFF);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l7 = ($l7 + 136) & 0xFFFFFFFF;
continue 1;
}
B149:
$l18 = (namespace\__loadI64(0 + 1298456));
$l11 = $l18 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)))) | ($l18 & -4294967296));
F320::run($l19, ($l19) ? ((($l16 === 0)) ? $l5 : 0) : $l5, $l16);
namespace\__storeI6432(0 + 1298456, $l18);
$l20 = (namespace\__loadI32($l0 + 3200));
namespace\__storeI64($l0 + 3200, 0);
$l5 = (namespace\__loadI64($l0 + 3208));
namespace\__storeI64($l0 + 3208, 0);
$l11 = (namespace\__loadI64($l0 + 3216));
namespace\__storeI64($l0 + 3216, 0);
namespace\__storeI64($l3 + 544, 0);
namespace\__storeI64($l3 + 552, 0);
namespace\__storeI64($l3 + 560, 0);
$l17 = ($l0 + 3200) & 0xFFFFFFFF;
$l9 = ($l3 + 472) & 0xFFFFFFFF;
$l10 = ((($l3 + 408) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l5))) { goto B191; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 272) & 0xFFFFFFFF, ($l20 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
if ((($l11 !== 0))) { goto B195; }
F487::run(($l3 + 272) & 0xFFFFFFFF);
B195:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
namespace\__copy($__bloodpdfEngineM, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 272) & 0xFFFFFFFF, 136);
$l18 = $l4;
$l7 = $l6;
$l19 = (namespace\__loadI32($l3 + 536));
if ((($l19 === 0))) { goto B190; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B190; }
if ((((namespace\__loadI32($l7)) !== $l19))) { goto B212; }
if (((namespace\__loadI328U((($l7 + 41) & 0xFFFFFFFF))))) { goto B189; }
B212:
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l7 = ($l7 + 48) & 0xFFFFFFFF;
continue 1;
}
B191:
if ((($l8 === 0))) { goto B225; }
namespace\f85($l6);
B225:
$l18 = (namespace\__loadI64(0 + 1298456));
$l16 = $l18 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l18 & -4294967296));
F320::run($l20, ($l20) ? ((($l11 === 0)) ? $l5 : 0) : $l5, $l11);
namespace\__storeI6432(0 + 1298456, $l18);
$l16 = (namespace\__loadI64($l3 + 560));
$l5 = (namespace\__loadI64($l3 + 552));
$l18 = $l5;
$l19 = (namespace\__loadI32($l3 + 544));
$l7 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B188; }
namespace\__copy($__bloodpdfEngineM, $l3, $l7, 136);
F485::run($l17, $l3);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l7 = ($l7 + 136) & 0xFFFFFFFF;
continue 1;
}
B190:
F485::run(($l3 + 544) & 0xFFFFFFFF, ($l3 + 272) & 0xFFFFFFFF);
continue 1;
B189:
namespace\__storeI64($l3 + 264, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l3 + 256, (namespace\__loadI64($l7 + 24)));
namespace\__storeI64($l3 + 248, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l3 + 240, (namespace\__loadI64($l7 + 8)));
$l19 = (namespace\__loadI328U((($l7 + 40) & 0xFFFFFFFF)));
$l7 = (namespace\__loadI32($l3 + 528));
if (((namespace\__loadI328U($l3 + 540)))) { goto B187; }
$t73 = namespace\__loadI32($l2);
$l18 = (namespace\__loadI64($l2 + 8));
$t75 = namespace\__loadI328U($l3 + 541);
$t76 = namespace\__loadF64($l3 + 496);
$t77 = namespace\__loadF64($l3 + 504);
$t78 = namespace\__loadF64($l3 + 512);
$t79 = namespace\__loadF64($l3 + 520);
F1112::run(($l3 + 136) & 0xFFFFFFFF, $l0, $l1, $l7, ($l3 + 240) & 0xFFFFFFFF, $l10, (($l18 === 0)) ? 1298688 : $t73, $l18, $l19, $t75, $t76, $t77, $t78, $t79);
goto B186;
B188:
$l18 = (namespace\__loadI64(0 + 1298456));
$l4 = $l18 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l4 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)))) | ($l18 & -4294967296));
F320::run($l19, ($l19) ? ((($l16 === 0)) ? $l5 : 0) : $l5, $l16);
namespace\__storeI6432(0 + 1298456, $l18);
goto B21;
B187:
$t81 = namespace\__loadI64($l0 + 1624);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t81 ^ \PHP_INT_MIN)))) { goto B183; }
$t83 = namespace\__loadI32($l3 + 532);
$t85 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t86 = namespace\__loadI328U($l3 + 541);
$t87 = namespace\__loadF64($l3 + 496);
$t88 = namespace\__loadF64($l3 + 504);
$t89 = namespace\__loadF64($l3 + 512);
$t90 = namespace\__loadF64($l3 + 520);
F1111::run(($l3 + 136) & 0xFFFFFFFF, $l0, $l1, $t83, $t85, $l9, ($l3 + 240) & 0xFFFFFFFF, $l10, $l19, $t86, $t87, $t88, $t89, $t90);
B186:
F171::run(($l3 + 408) & 0xFFFFFFFF);
namespace\f113($l2, ($l3 + 136) & 0xFFFFFFFF);
continue 1;
}
B183:
namespace\f48(285795719, 197);
namespace\__trap();
B59:
namespace\f48(285795719, 77);
namespace\__trap();
B58:
F485::run(($l3 + 1112) & 0xFFFFFFFF, ($l3 + 840) & 0xFFFFFFFF);
continue 1;
}
B26:
namespace\__storeI64($l0 + 3256, 0);
B21:
$__bloodpdfEngineG0 = ($l3 + 1136) & 0xFFFFFFFF;
}
}

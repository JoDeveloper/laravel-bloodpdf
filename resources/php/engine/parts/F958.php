<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F958 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__storeI328($l4, (namespace\__loadI328U($l4)) & 7);
$l6 = (namespace\__loadI64($l1 + 16));
$l7 = (namespace\__loadI64($l1 + 8));
if (($l2 & 255)) { goto B21; }
$l8 = ((($l6 >> 56) & 255)) & 31;
goto B20;
B21:
$l8 = ((($l6 >> 56) & 255)) & 31;
$l9 = (($l6 < -6917529027641081856)) ? $l8 : $l7;
if ((($l9 !== 0))) { goto B19; }
B20:
$t5 = namespace\__loadI32($l1);
$l3 = (int)(($l6 < -6917529027641081856));
$l2 = ($l3) ? $l1 : $t5;
$l6 = ($l3) ? $l8 : $l7;
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B35; }
$l3 = ($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = namespace\__loadI328S((($l3 + 4294967295) & 0xFFFFFFFF));
if (((($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) < namespace\__s32(0)))) { goto B35; }
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t9 = namespace\__loadI328S($l3);
if (((($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) < namespace\__s32(0)))) { goto B35; }
namespace\__storeI64($l5 + 264, 0);
namespace\__storeI64($l5 + 256, 2);
namespace\__storeI32($l5 + 248, $l3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (F728::run(($l5 + 248) & 0xFFFFFFFF));
if ((($l2 === 1114112))) { goto B50; }
$t13 = F2204::run($l4, $l2);
continue 1;
}
B50:
$l6 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 120, $l6);
namespace\__storeI64($l5 + 112, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 104, (namespace\__loadI64($l1)));
if ((($l6 > 0))) { goto B69; }
if ((($l6 !== -5764607523034234880))) { goto B68; }
B69:
namespace\f115(($l5 + 104) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 120));
B68:
$l7 = (namespace\__loadI64($l5 + 112));
$l4 = (namespace\__loadI32($l5 + 108));
$l2 = (namespace\__loadI32($l5 + 104));
goto B18;
B35:
namespace\__storeI64($l5 + 240, 0);
namespace\__storeI64($l5 + 232, $l6);
namespace\__storeI32($l5 + 224, $l2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (F728::run(($l5 + 224) & 0xFFFFFFFF));
if ((($l2 === 1114112))) { goto B90; }
$t25 = F2204::run($l4, $l2);
continue 1;
}
B90:
$l6 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 96, $l6);
namespace\__storeI64($l5 + 88, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l1)));
if ((($l6 > 0))) { goto B109; }
if ((($l6 !== -5764607523034234880))) { goto B108; }
B109:
namespace\f115(($l5 + 80) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 96));
B108:
$l7 = (namespace\__loadI64($l5 + 88));
$l4 = (namespace\__loadI32($l5 + 84));
$l2 = (namespace\__loadI32($l5 + 80));
goto B18;
B19:
namespace\f65(($l5 + 56) & 0xFFFFFFFF, $l3);
$l10 = (namespace\__loadI64($l5 + 72));
namespace\__storeI64($l5 + 288, $l10);
namespace\__storeI64($l5 + 280, (namespace\__loadI64($l5 + 64)));
namespace\__storeI64($l5 + 272, (namespace\__loadI64($l5 + 56)));
F284::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 272) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 48));
$l8 = (namespace\__loadI64($l5 + 40));
$l11 = (namespace\__loadI32($l5 + 36));
$l3 = (namespace\__loadI32($l5 + 32));
if ((($l10 < 1))) { goto B144; }
namespace\f64(($l5 + 272) & 0xFFFFFFFF);
B144:
namespace\__storeI32($l5 + 300, $l11);
namespace\__storeI32($l5 + 296, $l3);
namespace\__storeI64($l5 + 312, $l7);
namespace\__storeI64($l5 + 304, $l8);
$l10 = (($l7 >> 56) & 255);
if ((namespace\__ltu64(1, ((($l7 < -6917529027641081856)) ? ($l10 & 30) : $l8)))) { goto B154; }
$l3 = 0;
if ((($l7 < 1))) { goto B153; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
goto B153;
B154:
$l11 = (namespace\f66(($l5 + 296) & 0xFFFFFFFF, 1249184));
$l12 = (namespace\f66(($l5 + 296) & 0xFFFFFFFF, 1228240));
if (($l11 & 1)) { goto B168; }
if (($l12 & 1)) { goto B168; }
$l3 = 0;
if ((($l7 < 1))) { goto B153; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
goto B153;
B168:
$l11 = (int)(($l7 < -6917529027641081856));
if ((((($l11) ? ($l10 & 31) : $l8) !== 2))) { goto B179; }
$l3 = 1;
if ((($l7 < 1))) { goto B153; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
goto B153;
B179:
$l3 = (namespace\__loadI328U((((($l11) ? (($l5 + 296) & 0xFFFFFFFF) : $l3) + 2) & 0xFFFFFFFF)));
if ((($l3 !== 45))) { goto B189; }
$l3 = 1;
if ((($l7 < 1))) { goto B153; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
goto B153;
B189:
if ((($l7 < 1))) { goto B200; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B200:
$l3 = (int)(($l3 === 95));
B153:
namespace\f93(($l5 + 200) & 0xFFFFFFFF, $l9);
$t56 = namespace\__loadI32($l1);
$l1 = (($l6 < -6917529027641081856)) ? $l1 : $t56;
$t57 = (($l2 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t57 === 0) { goto B213; } elseif ($t57 === 1) { goto B212; } elseif ($t57 === 2) { goto B211; } else { goto B213; }
B213:
namespace\__storeI64($l5 + 192, 0);
namespace\__storeI64($l5 + 184, $l9);
namespace\__storeI32($l5 + 176, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (F728::run(($l5 + 176) & 0xFFFFFFFF));
if ((($l2 === 1114112))) { goto B210; }
F2205::run(($l5 + 200) & 0xFFFFFFFF, $l2, $l3);
$t60 = F2204::run($l4, $l2);
continue 1;
}
B212:
namespace\__storeI64($l5 + 168, 0);
namespace\__storeI64($l5 + 160, $l9);
namespace\__storeI32($l5 + 152, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (F728::run(($l5 + 152) & 0xFFFFFFFF));
if ((($l2 === 1114112))) { goto B210; }
$l1 = 305;
if (($l3 & ((int)(($l2 === 73))))) { goto B241; }
if ((((($l2 + 4294967231) & 0xFFFFFFFF) < 26))) { goto B244; }
if ((($l2 === 215))) { goto B247; }
if ((((($l2 + 4294967104) & 0xFFFFFFFF) < 31))) { goto B244; }
B247:
if ((((($l2 + 4294966256) & 0xFFFFFFFF) < 32))) { goto B244; }
if ((((int)(($l2 !== 930))) & ((int)(((($l2 + 4294966383) & 0xFFFFFFFF) < 27))))) { goto B244; }
if ((((($l2 + 4294966392) & 0xFFFFFFFF) >= 3))) { goto B257; }
$l1 = ($l2 + 37) & 0xFFFFFFFF;
goto B241;
B257:
if (((($l2 & 2097150) !== 910))) { goto B263; }
$l1 = ($l2 + 63) & 0xFFFFFFFF;
goto B241;
B263:
if (((($l2 & 2097136) !== 1024))) { goto B269; }
$l1 = $l2 | 80;
goto B241;
B269:
$l1 = 105;
if ((($l2 === 304))) { goto B276; }
$l1 = $l2;
if ((($l2 > 65535))) { goto B276; }
$l1 = 1228454;
$l6 = -2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
if ((!((17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B286; }
$l1 = $l2;
goto B276;
B286:
$l11 = (namespace\__loadI3216U($l1));
$l12 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l12;
if ((($l11 !== ($l2 & 65535)))) { continue 1; }
break;
}
$l1 = (namespace\__loadI3216U((($l12 + 4294967290) & 0xFFFFFFFF)));
B276:
if ((($l2 < 128))) { goto B241; }
if ((($l1 !== $l2))) { goto B241; }
$l1 = (F2206::run($l2, 0));
if ((($l1 > 1114111))) { goto B308; }
if ((((($l1 + 4294909952) & 0xFFFFFFFF) < 4294965248))) { goto B241; }
B308:
F51::run(929531700, 17);
namespace\__trap();
B244:
$l1 = ($l2 + 32) & 0xFFFFFFFF;
B241:
F1070::run(($l5 + 200) & 0xFFFFFFFF, $l1);
$t83 = F2204::run($l4, $l2);
continue 1;
}
B211:
namespace\__storeI64($l5 + 144, 0);
namespace\__storeI64($l5 + 136, $l9);
namespace\__storeI32($l5 + 128, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (F728::run(($l5 + 128) & 0xFFFFFFFF));
if ((($l2 === 1114112))) { goto B210; }
if (((((F2204::run($l4, $l2)) & 1) === 0))) { goto B335; }
if ((($l2 === 223))) { goto B340; }
if ((($l2 === 329))) { goto B340; }
if ((($l2 === 496))) { goto B340; }
if ((($l2 === 912))) { goto B340; }
if ((($l2 === 944))) { goto B340; }
if ((((($l2 + 4294903040) & 0xFFFFFFFF) >= 24))) { goto B339; }
B340:
F1070::run(($l5 + 200) & 0xFFFFFFFF, $l2);
continue 1;
B339:
$l1 = ($l2 + 4294966844) & 0xFFFFFFFF;
if ((($l1 >= 9))) { goto B357; }
F1070::run(($l5 + 200) & 0xFFFFFFFF, ((($l2 - (namespace\__remu(($l1 & 255), 3))) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF);
continue 1;
B357:
if ((((($l2 + 4294966799) & 0xFFFFFFFF) > 2))) { goto B364; }
F1070::run(($l5 + 200) & 0xFFFFFFFF, 498);
continue 1;
B364:
F2205::run(($l5 + 200) & 0xFFFFFFFF, $l2, 0);
continue 1;
B335:
F1070::run(($l5 + 200) & 0xFFFFFFFF, $l2);
continue 1;
}
B210:
F734::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 200) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 24));
$l7 = (namespace\__loadI64($l5 + 16));
$l4 = (namespace\__loadI32($l5 + 12));
$l2 = (namespace\__loadI32($l5 + 8));
B18:
namespace\__storeI32($l0, $l2);
namespace\__storeI32($l0 + 4, $l4);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
}
}

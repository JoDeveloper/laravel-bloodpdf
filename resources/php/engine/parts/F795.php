<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F795 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 1098060;
$l7 = 0;
$l1 = $l1 & 255;
$t0 = $l1;
if ($t0 === 0) { goto B11; } elseif ($t0 === 1) { goto B24; } elseif ($t0 === 2) { goto B23; } elseif ($t0 === 3) { goto B22; } elseif ($t0 === 4) { goto B13; } elseif ($t0 === 5) { goto B30; } elseif ($t0 === 6) { goto B19; } elseif ($t0 === 7) { goto B18; } elseif ($t0 === 8) { goto B17; } elseif ($t0 === 9) { goto B16; } elseif ($t0 === 10) { goto B29; } elseif ($t0 === 11) { goto B28; } elseif ($t0 === 12) { goto B27; } elseif ($t0 === 13) { goto B26; } elseif ($t0 === 14) { goto B25; } elseif ($t0 === 15) { goto B15; } elseif ($t0 === 16) { goto B14; } elseif ($t0 === 17) { goto B28; } elseif ($t0 === 18) { goto B21; } elseif ($t0 === 19) { goto B20; } elseif ($t0 === 20) { goto B11; } else { goto B11; }
B30:
if ((((($l2 + 9) & 0xFFFFFFFF) >= 19))) { goto B13; }
namespace\__zero24($l3 + 648);
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > namespace\__s32(4294967295)))) { goto B41; }
namespace\f99(($l3 + 648) & 0xFFFFFFFF, 45);
namespace\f99(($l3 + 648) & 0xFFFFFFFF, 48);
$l2 = (0 - $l2) & 0xFFFFFFFF;
goto B40;
B41:
namespace\f99(($l3 + 648) & 0xFFFFFFFF, 48);
B40:
namespace\f99(($l3 + 648) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
F709::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 648) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 40));
$l4 = (namespace\__loadI64($l3 + 32));
$l5 = (namespace\__loadI32($l3 + 28));
$l6 = (namespace\__loadI32($l3 + 24));
goto B11;
B29:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B13; }
namespace\__zero24($l3 + 696);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B68; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t9 = $l2;
$l2 = namespace\__divu($l2, 24);
$l6 = ($t9 + (namespace\__mul32($l2, 4294967272))) & 0xFFFFFFFF;
namespace\f134(($l3 + 696) & 0xFFFFFFFF, ((($l6 + ((int)(($l6 > 16)))) & 0xFFFFFFFF) + 945) & 0xFFFFFFFF);
continue 1;
}
B68:
namespace\__zero24($l3 + 672);
$l4 = (namespace\__loadI64($l3 + 704));
$l6 = (namespace\__loadI32($l3 + 696));
$l2 = ((((((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B89; }
$t13 = namespace\__loadI32($l2);
F1037::run(($l3 + 672) & 0xFFFFFFFF, $t13);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
continue 1;
}
B89:
if ((((namespace\__loadI64($l3 + 712)) === 0))) { goto B101; }
namespace\f85($l6);
B101:
F709::run(($l3 + 144) & 0xFFFFFFFF, ($l3 + 672) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 160));
$l4 = (namespace\__loadI64($l3 + 152));
$l5 = (namespace\__loadI32($l3 + 148));
$l6 = (namespace\__loadI32($l3 + 144));
goto B11;
B28:
F2041::run(($l3 + 192) & 0xFFFFFFFF, $l2);
namespace\__storeI64($l3 + 600, 0);
namespace\__storeI64($l3 + 608, 0);
namespace\__storeI64($l3 + 616, 0);
$l7 = (namespace\__loadI64($l3 + 208));
namespace\__storeI64($l3 + 640, $l7);
$l4 = (namespace\__loadI64($l3 + 200));
namespace\__storeI64($l3 + 632, $l4);
namespace\__storeI32($l3 + 628, (namespace\__loadI32($l3 + 196)));
$l2 = (namespace\__loadI32($l3 + 192));
namespace\__storeI32($l3 + 624, $l2);
$l6 = (int)(($l7 < -6917529027641081856));
$l4 = ($l6) ? (((($l7 >> 56) & 255)) & 31) : $l4;
$l2 = ($l6) ? (($l3 + 624) & 0xFFFFFFFF) : $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B140; }
$l6 = (namespace\__loadI328U($l2));
if ((($l6 !== 45))) { goto B139; }
namespace\f99(($l3 + 600) & 0xFFFFFFFF, 45);
goto B138;
B140:
if ((($l7 < 1))) { goto B150; }
namespace\f64(($l3 + 624) & 0xFFFFFFFF);
B150:
F709::run(($l3 + 168) & 0xFFFFFFFF, ($l3 + 600) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 184));
$l4 = (namespace\__loadI64($l3 + 176));
$l5 = (namespace\__loadI32($l3 + 172));
$l6 = (namespace\__loadI32($l3 + 168));
goto B11;
B139:
$l5 = ($l6 + 4294967248) & 0xFFFFFFFF;
if (((($l5 & 255) > 9))) { goto B138; }
if ((($l1 !== 11))) { goto B169; }
namespace\__store24($l3 + 504, 0, 30, 1048967);
F2078::run(($l3 + 600) & 0xFFFFFFFF, ($l3 + 504) & 0xFFFFFFFF, $l5 & 255, 3);
goto B138;
B169:
namespace\f99(($l3 + 600) & 0xFFFFFFFF, 217);
namespace\f99(($l3 + 600) & 0xFFFFFFFF, ($l6 + 112) & 0xFFFFFFFF);
B138:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B27:
if ((((($l2 + 4294967295) & 0xFFFFFFFF) >= 9999))) { goto B13; }
namespace\__zero24($l3 + 576);
$l1 = $l2 & 65535;
$l8 = namespace\__divu($l1, 10);
$l6 = namespace\__remu($l8, 10);
$l5 = namespace\__remu(((namespace\__divu($l1, 100)) & 255), 10);
if ((($l2 < 1000))) { goto B196; }
F1037::run(($l3 + 576) & 0xFFFFFFFF, ((namespace\__divu($l1, 1000)) + 1355) & 0xFFFFFFFF);
B196:
$l1 = namespace\__mul32($l8, 4294967286);
if ((($l5 === 0))) { goto B202; }
F1037::run(($l3 + 576) & 0xFFFFFFFF, ($l5 + 1346) & 0xFFFFFFFF);
B202:
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B208; }
F1037::run(($l3 + 576) & 0xFFFFFFFF, ($l6 + 1337) & 0xFFFFFFFF);
B208:
if (((($l2 & 65535) === 0))) { goto B213; }
F1037::run(($l3 + 576) & 0xFFFFFFFF, ($l2 | 1328) & 65535);
B213:
F709::run(($l3 + 216) & 0xFFFFFFFF, ($l3 + 576) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 232));
$l4 = (namespace\__loadI64($l3 + 224));
$l5 = (namespace\__loadI32($l3 + 220));
$l6 = (namespace\__loadI32($l3 + 216));
goto B11;
B26:
if ((((($l2 + 4294967295) & 0xFFFFFFFF) >= 19999))) { goto B13; }
namespace\__zero24($l3 + 552);
$l8 = (int)(($l2 < 10000));
if (($l8)) { goto B234; }
namespace\f98(($l3 + 552) & 0xFFFFFFFF, 1048597, 3);
B234:
$l6 = $l2 & 65535;
$l9 = namespace\__divu($l6, 10);
$l5 = namespace\__remu($l9, 10);
$l1 = namespace\__remu(((namespace\__divu($l6, 100)) & 255), 10);
$l4 = (namespace\__divu($l6, 1000));
$l4 = ($l8) ? $l4 : ((\is_int($v64 = $l4 + -10) ? $v64 : namespace\__add64($l4, -10)));
if ((($l4 === 0))) { goto B244; }
namespace\__store24($l3 + 480, 0, 108, 1048746);
F2078::run(($l3 + 552) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF, (\is_int($v64 = $l4 + 26) ? $v64 : namespace\__add64($l4, 26)), 3);
B244:
$l6 = namespace\__mul32($l9, 4294967286);
if ((($l1 === 0))) { goto B256; }
namespace\__store24($l3 + 456, 0, 108, 1048746);
F2078::run(($l3 + 552) & 0xFFFFFFFF, ($l3 + 456) & 0xFFFFFFFF, (($l1 + 17) & 0xFFFFFFFF), 3);
B256:
$l2 = ($l6 + $l2) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B266; }
namespace\__store24($l3 + 432, 0, 108, 1048746);
F2078::run(($l3 + 552) & 0xFFFFFFFF, ($l3 + 432) & 0xFFFFFFFF, (($l5 + 8) & 0xFFFFFFFF), 3);
B266:
if (((($l2 & 65535) === 0))) { goto B275; }
namespace\__store24($l3 + 408, 0, 108, 1048746);
F2078::run(($l3 + 552) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, namespace\__add64(($l2 & 65535), -1), 3);
B275:
F709::run(($l3 + 240) & 0xFFFFFFFF, ($l3 + 552) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 256));
$l4 = (namespace\__loadI64($l3 + 248));
$l5 = (namespace\__loadI32($l3 + 244));
$l6 = (namespace\__loadI32($l3 + 240));
goto B11;
B25:
if ((((($l2 + 4294967295) & 0xFFFFFFFF) >= 999))) { goto B13; }
namespace\__zero24($l3 + 528);
$l6 = namespace\__divu(($l2 & 65535), 100);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 < 5))) { goto B301; }
namespace\f98(($l3 + 528) & 0xFFFFFFFF, 1048898, 2);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B301:
if ((($l6 === 0))) { goto B311; }
F1037::run(($l3 + 528) & 0xFFFFFFFF, ($l6 + 1510) & 0xFFFFFFFF);
B311:
$t56 = ((namespace\__remu($l2, 100)) + 4294967281) & 0xFFFFFFFF;
if ($t56 === 0) { goto B319; } elseif ($t56 === 1) { goto B318; } else { goto B317; }
B319:
namespace\f98(($l3 + 528) & 0xFFFFFFFF, 1049019, 4);
goto B316;
B318:
namespace\f98(($l3 + 528) & 0xFFFFFFFF, 1049014, 4);
goto B316;
B317:
$l6 = namespace\__divu($l2, 10);
$l2 = ((namespace\__mul32($l6, 4294967286)) + $l2) & 0xFFFFFFFF;
$l6 = namespace\__remu($l6, 10);
if ((($l6 === 0))) { goto B331; }
namespace\__store24($l3 + 384, 0, 18, 1048924);
F2078::run(($l3 + 528) & 0xFFFFFFFF, ($l3 + 384) & 0xFFFFFFFF, (($l6 + 4294967295) & 0xFFFFFFFF), 2);
B331:
if ((($l2 === 0))) { goto B316; }
F1037::run(($l3 + 528) & 0xFFFFFFFF, ($l2 + 1487) & 0xFFFFFFFF);
B316:
F709::run(($l3 + 264) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 280));
$l4 = (namespace\__loadI64($l3 + 272));
$l5 = (namespace\__loadI32($l3 + 268));
$l6 = (namespace\__loadI32($l3 + 264));
goto B11;
B24:
$l7 = 0;
$l4 = 3;
$l6 = 1048963;
goto B11;
B23:
$l7 = 0;
$l4 = 3;
$l6 = 1048943;
goto B11;
B22:
$l7 = 0;
$l4 = 3;
$l6 = 1048901;
goto B11;
B21:
$l7 = 0;
$l4 = 3;
$l6 = 1048579;
goto B11;
B20:
$l7 = 0;
$l4 = 3;
$l6 = 1048593;
goto B11;
B19:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B13; }
F2079::run(($l3 + 48) & 0xFFFFFFFF, $l2, 0);
$l7 = (namespace\__loadI64($l3 + 64));
$l4 = (namespace\__loadI64($l3 + 56));
$l5 = (namespace\__loadI32($l3 + 52));
$l6 = (namespace\__loadI32($l3 + 48));
goto B11;
B18:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B13; }
F2079::run(($l3 + 72) & 0xFFFFFFFF, $l2, 1);
$l7 = (namespace\__loadI64($l3 + 88));
$l4 = (namespace\__loadI64($l3 + 80));
$l5 = (namespace\__loadI32($l3 + 76));
$l6 = (namespace\__loadI32($l3 + 72));
goto B11;
B17:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B13; }
F2080::run(($l3 + 96) & 0xFFFFFFFF, $l2, 0);
$l7 = (namespace\__loadI64($l3 + 112));
$l4 = (namespace\__loadI64($l3 + 104));
$l5 = (namespace\__loadI32($l3 + 100));
$l6 = (namespace\__loadI32($l3 + 96));
goto B11;
B16:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B13; }
F2080::run(($l3 + 120) & 0xFFFFFFFF, $l2, 1);
$l7 = (namespace\__loadI64($l3 + 136));
$l4 = (namespace\__loadI64($l3 + 128));
$l5 = (namespace\__loadI32($l3 + 124));
$l6 = (namespace\__loadI32($l3 + 120));
goto B11;
B15:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B13; }
namespace\__store24($l3 + 360, 0, 144, 1049032);
F2081::run(($l3 + 288) & 0xFFFFFFFF, ($l3 + 360) & 0xFFFFFFFF, (namespace\__remu((($l2 + 4294967295) & 0xFFFFFFFF), 48)));
$l7 = (namespace\__loadI64($l3 + 304));
$l4 = (namespace\__loadI64($l3 + 296));
$l5 = (namespace\__loadI32($l3 + 292));
$l6 = (namespace\__loadI32($l3 + 288));
goto B11;
B14:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > namespace\__s32(0)))) { goto B12; }
B13:
F2041::run($l3, $l2);
$l7 = (namespace\__loadI64($l3 + 16));
$l4 = (namespace\__loadI64($l3 + 8));
$l5 = (namespace\__loadI32($l3 + 4));
$l6 = (namespace\__loadI32($l3));
goto B11;
B12:
namespace\__store24($l3 + 336, 0, 144, 1048601);
F2081::run(($l3 + 312) & 0xFFFFFFFF, ($l3 + 336) & 0xFFFFFFFF, (namespace\__remu((($l2 + 4294967295) & 0xFFFFFFFF), 48)));
$l7 = (namespace\__loadI64($l3 + 328));
$l4 = (namespace\__loadI64($l3 + 320));
$l5 = (namespace\__loadI32($l3 + 316));
$l6 = (namespace\__loadI32($l3 + 312));
B11:
namespace\__storeI32($l0, $l6);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 720) & 0xFFFFFFFF;
}
}

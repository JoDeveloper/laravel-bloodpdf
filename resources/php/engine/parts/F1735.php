<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1735 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 2848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__fill($__bloodpdfEngineM, ($l3 + 1816) & 0xFFFFFFFF, 0, 288);
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1) === 0))) { goto B10; }
$l5 = (F378::run(($l1 + 2176) & 0xFFFFFFFF, $l2));
if (((($l5 & 255) !== 1))) { goto B16; }
$l4 = (namespace\__loadI32($l1 + 3128));
$l6 = (namespace\__loadI64($l1 + 3136));
$l5 = (F1724::run((($l6 === 0)) ? 1298688 : $l4, $l6, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
$l2 = ($l4 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
$t9 = namespace\__loadI32($l2 + 80);
namespace\__storeF64($l0 + 16, ((float)$t9) * (0.75));
$t10 = namespace\__loadI32($l2 + 76);
namespace\__storeF64($l0 + 8, ((float)$t10) * (0.75));
$l4 = 1;
goto B10;
B16:
$l1 = ($l1 + 2688) & 0xFFFFFFFF;
F297::run(($l3 + 2744) & 0xFFFFFFFF, $l1, $l2, 0);
if ((((namespace\__loadI328U($l3 + 2744)) === 0))) { goto B43; }
$l2 = ($l3 + 2752) & 0xFFFFFFFF;
goto B42;
B43:
F298::run(($l3 + 2712) & 0xFFFFFFFF, $l1, $l2);
if ((((namespace\__loadI328U($l3 + 2712)) === 0))) { goto B53; }
namespace\__storeI64($l3 + 2384, (namespace\__loadI64($l3 + 2736)));
namespace\__storeI64($l3 + 2376, (namespace\__loadI64($l3 + 2728)));
namespace\__storeI64($l3 + 2368, (namespace\__loadI64($l3 + 2720)));
namespace\__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
goto B52;
B53:
namespace\f65($l3, $l2);
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 2704, $l5);
$l6 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 2696, $l6);
namespace\__storeI32($l3 + 2692, (namespace\__loadI32($l3 + 4)));
$l2 = (namespace\__loadI32($l3));
namespace\__storeI32($l3 + 2688, $l2);
$l4 = (int)(($l5 < -6917529027641081856));
$l6 = ($l4) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((((4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B81; }
if ((($l5 < 1))) { goto B51; }
$l2 = ($l3 + 2688) & 0xFFFFFFFF;
goto B80;
B81:
if ((($l6 === 5))) { goto B91; }
$t25 = namespace\__loadI328S(((((($l5 < -6917529027641081856)) ? (($l3 + 2688) & 0xFFFFFFFF) : $l2) + 5) & 0xFFFFFFFF));
if (((($t25 >= 0x80000000 ? $t25 - 0x100000000 : $t25) <= namespace\__s32(4294967231)))) { goto B78; }
B91:
namespace\__storeI64($l3 + 2240, -5764607523034234880);
namespace\__storeI64($l3 + 2232, 5);
namespace\__storeI32($l3 + 2228, 0);
namespace\__storeI32($l3 + 2224, ($l4) ? (($l3 + 2688) & 0xFFFFFFFF) : $l2);
if (((F299::run(($l3 + 2224) & 0xFFFFFFFF, 1225784)) & 1)) { goto B102; }
if ((((namespace\__loadI64($l3 + 2704)) < 1))) { goto B51; }
$l2 = ($l3 + 2688) & 0xFFFFFFFF;
goto B80;
B102:
$t31 = F300::run(($l3 + 2688) & 0xFFFFFFFF);
F301::run(($l3 + 2488) & 0xFFFFFFFF, $l1, $t31, ($l3 + 2688) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l3 + 2488)) === 0))) { goto B114; }
if ((((namespace\__loadI64($l3 + 2704)) < 1))) { goto B118; }
namespace\f64(($l3 + 2688) & 0xFFFFFFFF);
B118:
namespace\__copy($__bloodpdfEngineM, ($l3 + 2592) & 0xFFFFFFFF, ($l3 + 2496) & 0xFFFFFFFF, 96);
$l2 = ($l3 + 2592) & 0xFFFFFFFF;
goto B42;
B114:
F302::run(($l3 + 2248) & 0xFFFFFFFF, 0, ($l3 + 2688) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l3 + 2248)))) { goto B129; }
$l2 = (namespace\__loadI328U($l3 + 2256));
namespace\__copy($__bloodpdfEngineM, ($l3 + 2361) & 0xFFFFFFFF, ($l3 + 2257) & 0xFFFFFFFF, 103);
if ((((namespace\__loadI64($l3 + 2704)) < 1))) { goto B136; }
namespace\f64(($l3 + 2688) & 0xFFFFFFFF);
B136:
namespace\__storeI328($l3 + 2248, $l2);
namespace\__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
$t41 = $l2;
if ($t41 === 0) { goto B41; } elseif ($t41 === 1) { goto B52; } else { goto B79; }
B129:
$l2 = ($l3 + 2256) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 2480, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l3 + 2472, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3 + 2464, (namespace\__loadI64($l2)));
$l2 = ($l3 + 2464) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 2704)) < 1))) { goto B80; }
namespace\f64(($l3 + 2688) & 0xFFFFFFFF);
B80:
namespace\f64($l2);
goto B51;
B79:
F286::run(($l3 + 2248) & 0xFFFFFFFF);
goto B51;
B78:
namespace\f52(1245349413, 38);
namespace\__trap();
B52:
namespace\__storeI64($l3 + 2120, (namespace\__loadI64($l3 + 2272)));
namespace\__storeI64($l3 + 2112, (namespace\__loadI64($l3 + 2264)));
namespace\__storeI64($l3 + 2104, (namespace\__loadI64($l3 + 2256)));
F1384::run(($l3 + 1816) & 0xFFFFFFFF, ($l3 + 2104) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 2120)) < 1))) { goto B176; }
namespace\f64(($l3 + 2104) & 0xFFFFFFFF);
B176:
namespace\__copy($__bloodpdfEngineM, ($l3 + 1536) & 0xFFFFFFFF, ($l3 + 1816) & 0xFFFFFFFF, 280);
$l5 = (namespace\__loadI64($l3 + 2096));
if (((($l5 & 255) !== 1))) { goto B183; }
$l4 = 1;
F1385::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 1536) & 0xFFFFFFFF, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF), 1);
F337::run(($l3 + 1536) & 0xFFFFFFFF);
$l7 = (namespace\__loadF64($l3 + 1504));
$l8 = (namespace\__loadF64($l3 + 1512));
$l5 = (namespace\__loadI64($l3 + 1520));
F1386::run(($l3 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 32, $l5);
namespace\__storeI64($l0 + 24, 1);
namespace\__storeF64($l0 + 16, (($l8 > (0.0))) ? $l8 : (100.0));
namespace\__storeF64($l0 + 8, (($l7 > (0.0))) ? $l7 : (100.0));
goto B10;
B183:
F337::run(($l3 + 1816) & 0xFFFFFFFF);
B51:
$l4 = 0;
goto B10;
B42:
namespace\__copy($__bloodpdfEngineM, ($l3 + 2368) & 0xFFFFFFFF, $l2, 96);
namespace\__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
B41:
namespace\__copy($__bloodpdfEngineM, ($l3 + 2128) & 0xFFFFFFFF, ($l3 + 2256) & 0xFFFFFFFF, 96);
$l2 = (namespace\__loadI32($l3 + 2204));
$l1 = (namespace\__loadI32($l3 + 2208));
F1383::run(($l3 + 2128) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeF64($l0 + 16, ((float)$l1) * (0.75));
namespace\__storeF64($l0 + 8, ((float)$l2) * (0.75));
$l4 = 1;
B10:
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 2848) & 0xFFFFFFFF;
}
}

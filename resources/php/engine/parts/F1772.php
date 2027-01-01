<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1772 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l16 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
$t0 = namespace\__loadI64($l1 + 264);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B16; }
$l17 = ((namespace\__loadI32($l1 + 256)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (F156::run($l17));
$l19 = (namespace\__loadI328U($l17 + 3038));
$l20 = (namespace\__loadI328U($l17 + 3104));
$l21 = (namespace\__loadI64($l1 + 3184));
$l17 = $l11 & ((int)((($l12 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))));
if (($l17)) { goto B29; }
$t8 = namespace\__loadI64($l1 + 3208);
if (((($l18 & ((int)((($l13 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN))))) !== 1))) { goto B28; }
B29:
$l22 = 0.0;
$l23 = 0.0;
$l24 = (namespace\__loadF64($l7 + 24));
$t11 = namespace\__loadF64($l7 + 8);
$l25 = ($l9 - $l24) - $t11;
if (((((int)(($l25 >= (0.0)))) === 0))) { goto B41; }
$l23 = $l25;
if ((($l25 != (0.0)))) { goto B41; }
$l23 = 0.0;
B41:
$l25 = (namespace\__loadF64($l7));
$t15 = namespace\__loadF64($l7 + 16);
$l26 = ($l10 - $l25) - $t15;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B53; }
$l22 = $l26;
if ((($l26 != (0.0)))) { goto B53; }
$l22 = 0.0;
B53:
namespace\__storeF64($l16 + 160, $l22);
namespace\__storeF64($l16 + 152, $l23);
namespace\__storeF64($l16 + 144, $l25);
namespace\__storeF64($l16 + 136, $l24);
if ((($l17 === 0))) { goto B69; }
namespace\__storeI64($l16 + 168, 0);
namespace\__storeI64($l16 + 176, 0);
namespace\__storeI64($l16 + 184, 0);
$l11 = ($l1 + 3176) & 0xFFFFFFFF;
$l17 = ($l16 + 344) & 0xFFFFFFFF;
$l27 = ($l16 + 200) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B78; }
F549::run(($l16 + 192) & 0xFFFFFFFF, $l11);
if (((namespace\__loadI328U($l16 + 192)))) { goto B84; }
namespace\__copy($__bloodpdfEngineM, $l17, $l27, 136);
namespace\__copy($__bloodpdfEngineM, ($l16 + 480) & 0xFFFFFFFF, $l17, 136);
F550::run(($l16 + 168) & 0xFFFFFFFF, ($l16 + 480) & 0xFFFFFFFF);
B84:
$l21 = (namespace\__loadI64($l1 + 3184));
continue 1;
}
B78:
F551::run($l1, $l2, ($l16 + 168) & 0xFFFFFFFF, ($l16 + 136) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
B69:
$l21 = (namespace\__loadI64($l1 + 3208));
if (((($l18 & ((int)((($l13 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))))) !== 1))) { goto B28; }
namespace\__storeI64($l16 + 616, 0);
namespace\__storeI64($l16 + 624, 0);
namespace\__storeI64($l16 + 632, 0);
$l11 = ($l1 + 3200) & 0xFFFFFFFF;
$l17 = ($l16 + 344) & 0xFFFFFFFF;
$l27 = ($l16 + 200) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B109; }
F549::run(($l16 + 192) & 0xFFFFFFFF, $l11);
if (((namespace\__loadI328U($l16 + 192)))) { goto B115; }
namespace\__copy($__bloodpdfEngineM, $l17, $l27, 136);
namespace\__copy($__bloodpdfEngineM, ($l16 + 480) & 0xFFFFFFFF, $l17, 136);
F550::run(($l16 + 616) & 0xFFFFFFFF, ($l16 + 480) & 0xFFFFFFFF);
B115:
$l21 = (namespace\__loadI64($l1 + 3208));
continue 1;
}
B109:
F551::run($l1, $l2, ($l16 + 616) & 0xFFFFFFFF, ($l16 + 136) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
B28:
namespace\__storeI64($l16 + 64, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l16 + 56, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l16 + 48, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l16 + 40, (namespace\__loadI64($l8)));
namespace\__storeI64($l16 + 72, (namespace\__loadI64($l6)));
namespace\__storeI64($l16 + 80, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l16 + 88, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l16 + 96, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l16 + 104, (namespace\__loadI64($l7)));
namespace\__storeI64($l16 + 112, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l16 + 120, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l16 + 128, (namespace\__loadI64($l7 + 24)));
$l17 = (F145::run(($l1 + 2000) & 0xFFFFFFFF, ($l16 + 40) & 0xFFFFFFFF));
namespace\__storeI64($l16 + 16, 0);
namespace\__storeI64($l16 + 8, 0);
namespace\__storeF64($l16 + 32, $l10);
namespace\__storeF64($l16 + 24, $l9);
F146::run($l0, $l3, ($l16 + 8) & 0xFFFFFFFF, $l5, $l17, 0, 0, $l15);
F868::run($l1, $l0, $l4, $l14);
F959::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l16 + 640) & 0xFFFFFFFF;
return;
B16:
namespace\f48(530330718, 1);
namespace\__trap();
}
}

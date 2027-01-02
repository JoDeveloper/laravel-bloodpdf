<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1777 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l16 = ($__bloodpdfEngineG0 - 784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
$t0 = namespace\__loadI64($l1 + 736);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B18; }
$l17 = ((namespace\__loadI32($l1 + 728)) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (F152::run($l17));
$l19 = (namespace\__loadI328U($l17 + 3062));
$l20 = (namespace\__loadI328U($l17 + 3128));
$l21 = ($l1 + 4256) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l16 + 272) & 0xFFFFFFFF, $l21, 40);
namespace\__storeI328($l1 + 4256, 0);
$l22 = (namespace\__loadI64($l1 + 4456));
$l17 = $l11 & ((int)((($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))));
if (($l17)) { goto B34; }
$t8 = namespace\__loadI64($l1 + 4480);
if (((($l18 & ((int)((($l13 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN))))) !== 1))) { goto B33; }
B34:
$l23 = 0.0;
$l24 = 0.0;
$l25 = (namespace\__loadF64($l7 + 24));
$t11 = namespace\__loadF64($l7 + 8);
$l26 = ($l9 - $l25) - $t11;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B46; }
$l24 = $l26;
if ((($l26 != (0.0)))) { goto B46; }
$l24 = 0.0;
B46:
$l26 = (namespace\__loadF64($l7));
$t15 = namespace\__loadF64($l7 + 16);
$l27 = ($l10 - $l26) - $t15;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B58; }
$l23 = $l27;
if ((($l27 != (0.0)))) { goto B58; }
$l23 = 0.0;
B58:
namespace\__storeF64($l16 + 264, $l23);
namespace\__storeF64($l16 + 256, $l24);
namespace\__storeF64($l16 + 248, $l26);
namespace\__storeF64($l16 + 240, $l25);
if ((($l17 === 0))) { goto B74; }
namespace\__storeI64($l16 + 312, 0);
namespace\__storeI64($l16 + 320, 0);
namespace\__storeI64($l16 + 328, 0);
$l11 = ($l1 + 4448) & 0xFFFFFFFF;
$l17 = ($l16 + 487) & 0xFFFFFFFF;
$l28 = ($l16 + 344) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B83; }
F538::run(($l16 + 336) & 0xFFFFFFFF, $l11);
if (((namespace\__loadI328U($l16 + 336)))) { goto B89; }
namespace\__copy($__bloodpdfEngineM, $l17, $l28, 136);
namespace\__copy($__bloodpdfEngineM, ($l16 + 624) & 0xFFFFFFFF, $l17, 136);
F539::run(($l16 + 312) & 0xFFFFFFFF, ($l16 + 624) & 0xFFFFFFFF);
B89:
$l22 = (namespace\__loadI64($l1 + 4456));
continue 1;
}
B83:
F540::run($l1, $l2, ($l16 + 312) & 0xFFFFFFFF, ($l16 + 240) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
B74:
$l22 = (namespace\__loadI64($l1 + 4480));
if (((($l18 & ((int)((($l13 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))))) !== 1))) { goto B33; }
namespace\__storeI64($l16 + 760, 0);
namespace\__storeI64($l16 + 768, 0);
namespace\__storeI64($l16 + 776, 0);
$l11 = ($l1 + 4472) & 0xFFFFFFFF;
$l17 = ($l16 + 487) & 0xFFFFFFFF;
$l28 = ($l16 + 344) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B114; }
F538::run(($l16 + 336) & 0xFFFFFFFF, $l11);
if (((namespace\__loadI328U($l16 + 336)))) { goto B120; }
namespace\__copy($__bloodpdfEngineM, $l17, $l28, 136);
namespace\__copy($__bloodpdfEngineM, ($l16 + 624) & 0xFFFFFFFF, $l17, 136);
F539::run(($l16 + 760) & 0xFFFFFFFF, ($l16 + 624) & 0xFFFFFFFF);
B120:
$l22 = (namespace\__loadI64($l1 + 4480));
continue 1;
}
B114:
F540::run($l1, $l2, ($l16 + 760) & 0xFFFFFFFF, ($l16 + 240) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
B33:
namespace\__storeI64($l16 + 56, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l16 + 48, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l16 + 40, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l16 + 32, (namespace\__loadI64($l8)));
namespace\__storeI64($l16 + 64, (namespace\__loadI64($l6)));
namespace\__storeI64($l16 + 72, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l16 + 80, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l16 + 88, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l16 + 96, (namespace\__loadI64($l7)));
namespace\__storeI64($l16 + 104, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l16 + 112, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l16 + 120, (namespace\__loadI64($l7 + 24)));
$l11 = ($l1 + 3024) & 0xFFFFFFFF;
$l17 = (F140::run($l11, ($l16 + 32) & 0xFFFFFFFF));
namespace\__storeI64($l16 + 8, 0);
namespace\__storeI64($l16, 0);
namespace\__storeF64($l16 + 24, $l10);
namespace\__storeF64($l16 + 16, $l9);
F141::run(($l16 + 128) & 0xFFFFFFFF, $l3, $l16, $l5, $l17, 0, 0, $l15);
F905::run($l1, ($l16 + 128) & 0xFFFFFFFF, $l4, $l14);
F999::run($l1, $l2, ($l16 + 128) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l1 + 4256)) === 0))) { goto B169; }
$l22 = (F915::run(($l16 + 128) & 0xFFFFFFFF, $l11));
namespace\__copy($__bloodpdfEngineM, ($l16 + 336) & 0xFFFFFFFF, $l21, 40);
$l13 = (namespace\__loadI64($l1 + 3184));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B17; }
$l17 = (namespace\__loadI32($l1 + 3176));
if ((((namespace\__loadI64($l1 + 3192)) !== 0))) { goto B182; }
namespace\__store24($l16 + 480, 0, $l13, $l17);
F754::run(($l16 + 480) & 0xFFFFFFFF, $l13, $l13, 1060661437);
$l17 = (namespace\__loadI32($l16 + 480));
$l13 = (namespace\__loadI64($l16 + 488));
namespace\__store24($l1 + 3176, (namespace\__loadI64($l16 + 496)), $l13, $l17);
B182:
namespace\__copy($__bloodpdfEngineM, ((($l17 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ($l16 + 336) & 0xFFFFFFFF, 40);
B169:
namespace\__copy($__bloodpdfEngineM, $l21, ($l16 + 272) & 0xFFFFFFFF, 40);
namespace\__copy($__bloodpdfEngineM, $l0, ($l16 + 128) & 0xFFFFFFFF, 112);
$__bloodpdfEngineG0 = ($l16 + 784) & 0xFFFFFFFF;
return;
B18:
namespace\f48(530330718, 1);
namespace\__trap();
B17:
namespace\f48(530330718, 142);
namespace\__trap();
}
}

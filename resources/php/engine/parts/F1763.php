<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1763 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((($l4 & 1) === 0))) { goto B14; }
F916::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l3);
$l6 = (namespace\__loadI64($l5 + 24));
goto B13;
B14:
F917::run(($l5 + 40) & 0xFFFFFFFF, $l1, $l3);
$l6 = (namespace\__loadI64($l5 + 40));
B13:
if (((($l6 & 255) !== 1))) { goto B29; }
$l6 = (($l6 >> 32) & 4294967295);
$t4 = namespace\__loadI64($l1 + 736);
if (((($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B32; }
namespace\f48(1889243560, 16);
namespace\__trap();
B32:
$l4 = ((namespace\__loadI32($l1 + 728)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4 + 3110)) === 0))) { goto B29; }
if ((((namespace\__loadI328U((($l4 + 3059) & 0xFFFFFFFF))) === 20))) { goto B29; }
if ((((namespace\__loadI328U($l4 + 3060)) === 2))) { goto B29; }
$t13 = namespace\__loadI32($l4 + 2168);
$l6 = (namespace\__loadI64($l4 + 2176));
F913::run($l5, $l1, $l4, (($l6 === 0)) ? 1299584 : $t13, $l6, $l3);
namespace\__storeI64($l5 + 216, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l5 + 208, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l5 + 200, (namespace\__loadI64($l5)));
$l1 = (namespace\__loadI328U((($l4 + 3059) & 0xFFFFFFFF)));
if ((($l1 > 7))) { goto B63; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 168)) { goto B62; }
B63:
if (((F1275::run($l1)) & 1)) { goto B62; }
if ((((namespace\__loadI328U($l4 + 3111)) === 0))) { goto B61; }
B62:
F1690::run($l0, $l2, $l4, ($l5 + 200) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 216)) < 1))) { goto B26; }
namespace\f64(($l5 + 200) & 0xFFFFFFFF);
goto B26;
B61:
F1617::run(($l5 + 152) & 0xFFFFFFFF, $l2, ($l5 + 200) & 0xFFFFFFFF, $l4);
$l6 = (namespace\__loadI64($l5 + 216));
$t28 = namespace\__loadI64($l5 + 208);
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t28;
if ((($l6 < 1))) { goto B90; }
namespace\f64(($l5 + 200) & 0xFFFFFFFF);
B90:
if ((($l7 !== 0))) { goto B95; }
namespace\__copy($__bloodpdfEngineM, $l0, ($l5 + 152) & 0xFFFFFFFF, 48);
goto B26;
B95:
$l8 = 0.0;
F138::run(($l5 + 120) & 0xFFFFFFFF, $l4, 0.0);
F139::run(($l5 + 88) & 0xFFFFFFFF, $l4);
F561::run(($l5 + 56) & 0xFFFFFFFF, $l4, 0.0);
$l9 = 0.0;
$t31 = namespace\__loadF64($l5 + 144);
$t32 = namespace\__loadF64($l5 + 112);
$t33 = namespace\__loadF64($l5 + 80);
$l10 = ($t31 + $t32) + $t33;
$t34 = namespace\__loadF64($l5 + 168);
$t35 = namespace\__loadF64($l5 + 128);
$t36 = namespace\__loadF64($l5 + 96);
$t37 = namespace\__loadF64($l5 + 64);
$l11 = ($t35 + $t36) + $t37;
$l1 = (namespace\__loadI328U($l5 + 192));
$l12 = ($l10 + $t34) + (($l1) ? $l11 : (0.0));
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B106; }
$l9 = $l12;
if ((($l12 != (0.0)))) { goto B106; }
$l9 = 0.0;
B106:
$t41 = namespace\__loadF64($l5 + 176);
$l12 = ($l11 + $t41) + (($l1) ? $l10 : (0.0));
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B126; }
$l8 = $l12;
if ((($l12 != (0.0)))) { goto B126; }
$l8 = 0.0;
B126:
$l11 = $l10 + $l11;
$l10 = (namespace\__loadF64($l5 + 184));
if (($l1)) { goto B28; }
if ((($l10 > $l8))) { goto B28; }
$l13 = $l8;
if ((($l10 != $l8))) { goto B27; }
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
goto B27;
B29:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
namespace\__storeI328($l0 + 40, 1);
goto B26;
B28:
$l13 = $l10;
B27:
$l10 = 0.0;
$l12 = 0.0;
$t48 = namespace\__loadF64($l5 + 152);
$l14 = $l11 + $t48;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B157; }
$l12 = $l14;
if ((($l14 != (0.0)))) { goto B157; }
$l12 = 0.0;
B157:
$t51 = namespace\__loadF64($l5 + 160);
$l11 = $l11 + $t51;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B167; }
$l10 = $l11;
if ((($l11 != (0.0)))) { goto B167; }
$l10 = 0.0;
B167:
namespace\__storeI328($l0 + 41, (namespace\__loadI328U($l5 + 193)));
namespace\__storeI328($l0 + 40, $l1);
namespace\__storeF64($l0 + 32, $l13);
namespace\__storeF64($l0 + 24, $l8);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeF64($l0, $l12);
B26:
$__bloodpdfEngineG0 = ($l5 + 224) & 0xFFFFFFFF;
}
}

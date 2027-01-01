<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F535 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l1 + 2496) & 0xFFFFFFFF;
F527::run(($l6 + 24) & 0xFFFFFFFF, $l7, $l3);
$l8 = 0.0;
$l9 = 0;
$l10 = (namespace\__loadI64($l6 + 24));
if (((($l10 & 255) !== 1))) { goto B21; }
$l10 = (($l10 >> 32) & 4294967295);
$l11 = ($l10 & 0xFFFFFFFF);
if (((((F528::run($l7, $l11, 1248728)) & 1) === 0))) { goto B21; }
$l7 = 0;
$t4 = namespace\__loadI64($l1 + 2432);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B32; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B32:
$t8 = namespace\__loadI64($l1 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B40; }
$l11 = ((namespace\__loadI32($l1 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l11 + 3104));
F551::run(($l6 + 320) & 0xFFFFFFFF, $l11, $l4);
F143::run(($l6 + 288) & 0xFFFFFFFF, $l11, $l4);
F144::run(($l6 + 256) & 0xFFFFFFFF, $l11);
namespace\f552(($l6 + 8) & 0xFFFFFFFF, ($l11 + 1448) & 0xFFFFFFFF, $l4);
$l12 = (namespace\__loadF64($l6 + 312));
$l8 = (namespace\__loadF64($l6 + 296));
$l13 = (namespace\__loadF64($l6 + 280));
$l14 = (namespace\__loadF64($l6 + 264));
$l15 = (($l12 + $l8) + $l13) + $l14;
if ((((namespace\__loadI64($l6 + 8)) !== 1))) { goto B62; }
$t18 = namespace\__loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t19 = namespace\__loadI64($l6 + 16);
$l16 = (F553::run($t18, \unpack('e', \pack('q', $t19))[1], $l8, $l12, $l14, $l13));
$l17 = (namespace\__loadI328U((($l11 + 1632) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI328U((($l11 + 1680) & 0xFFFFFFFF)));
goto B61;
B62:
$l16 = 0.0;
$t23 = namespace\__loadF64($l6 + 344);
$l18 = (namespace\__loadI328U((($l11 + 1680) & 0xFFFFFFFF)));
$t25 = namespace\__loadF64($l6 + 328);
$l17 = (namespace\__loadI328U((($l11 + 1632) & 0xFFFFFFFF)));
$l19 = (($l4 - (($l18) ? $t23 : (0.0))) - (($l17) ? $t25 : (0.0))) - $l15;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B61; }
$l16 = 0.0;
if ((($l19 == (0.0)))) { goto B61; }
$l16 = $l19;
B61:
$l16 = (F554::run($l11, $l16, $l4, $l8, $l12, $l14, $l13));
F555::run((int)((($l18 & 255) === 0)), (int)((($l17 & 255) === 0)), $l4, $l15 + $l16, ($l6 + 320) & 0xFFFFFFFF);
$l8 = ((namespace\__loadF64($l6 + 328)) + $l14) + $l8;
$l13 = ((namespace\__loadF64($l6 + 344)) + $l13) + $l12;
$t32 = namespace\__loadF64($l6 + 320);
$t33 = namespace\__loadF64($l6 + 256);
$t34 = namespace\__loadF64($l6 + 288);
$l12 = ($t32 + $t33) + $t34;
goto B20;
B40:
namespace\f48(1884259865, 24);
namespace\__trap();
B21:
$l7 = 0;
$l13 = 0.0;
$l12 = 0.0;
$l16 = $l4;
B20:
$t35 = namespace\__loadI64($l1 + 2432);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B112; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B112:
$t39 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN)))) { goto B121; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) & 30) !== 4))) { goto B126; }
namespace\__storeI64($l6 + 144, 0);
namespace\__storeI64($l6 + 136, 0);
F556::run(($l6 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l16, $l5, 1245680, 0, 0.0, ($l6 + 136) & 0xFFFFFFFF);
goto B125;
B126:
F557::run(($l6 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l16, $l5, 1245680, 0, 0.0);
B125:
if ((($l12 != (0.0)))) { goto B139; }
if ((($l13 != (0.0)))) { goto B139; }
if (((($l7 | ((int)(($l8 != (0.0))))) === 0))) { goto B138; }
B139:
$t47 = namespace\__loadI64($l1 + 3160);
$l3 = (namespace\__loadI32($l6 + 240));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t47 ^ \PHP_INT_MIN)))) { goto B120; }
$l9 = ($l6 + 72) & 0xFFFFFFFF;
$l3 = ((namespace\__loadI32($l1 + 3152)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l3 + 56)));
$l9 = ($l6 + 104) & 0xFFFFFFFF;
namespace\__storeI64($l9, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l3 + 80)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l3 + 88)));
$l5 = (namespace\__loadF64($l3 + 24));
$l14 = (namespace\__loadF64($l3));
$l4 = (namespace\__loadF64($l3 + 8));
$l15 = (namespace\__loadF64($l6 + 168));
namespace\__storeF64($l6 + 56, (namespace\__loadF64($l3 + 16)));
namespace\__storeF64($l6 + 48, $l8 + $l4);
namespace\__storeF64($l6 + 40, $l12 + $l14);
namespace\__storeF64($l6 + 64, $l13 + (($l7) ? (($l16 - $l4) - $l15) : $l5));
namespace\__storeI32($l6 + 240, (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF)));
B138:
namespace\__copy($__bloodpdfEngineM, $l0, ($l6 + 152) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 352) & 0xFFFFFFFF;
return;
B121:
namespace\f48(1884259865, 167);
namespace\__trap();
B120:
namespace\f48(1884259865, 217);
namespace\__trap();
}
}

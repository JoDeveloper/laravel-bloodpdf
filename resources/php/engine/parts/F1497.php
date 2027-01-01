<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1497 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l9 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadI64($l1 + 264));
$l11 = (namespace\__loadI32($l3 + 44));
$l12 = $l11;
if ((((namespace\__loadI328U($l3 + 48)) !== 1))) { goto B25; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B21; }
$l4 = (namespace\__loadI32($l1 + 256));
$t6 = namespace\__loadI32($l3 + 40);
F471::run(($l9 + 32) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $t6);
$l10 = (namespace\__loadI64($l9 + 48));
namespace\__storeI64($l9 + 128, $l10);
namespace\__storeI64($l9 + 120, (namespace\__loadI64($l9 + 40)));
namespace\__storeI64($l9 + 112, (namespace\__loadI64($l9 + 32)));
$l3 = ($l4 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = namespace\__loadI328U($l3 + 3055);
F1488::run(($l9 + 8) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $t10);
$l12 = (namespace\__loadI64($l9 + 24));
namespace\__storeI64($l9 + 104, $l12);
namespace\__storeI64($l9 + 96, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l9 + 88, (namespace\__loadI64($l9 + 8)));
if ((($l10 < 1))) { goto B52; }
namespace\f64(($l9 + 112) & 0xFFFFFFFF);
B52:
F1541::run(($l9 + 328) & 0xFFFFFFFF, $l2, ($l9 + 88) & 0xFFFFFFFF, $l3);
if ((($l12 < 1))) { goto B58; }
namespace\f64(($l9 + 88) & 0xFFFFFFFF);
B58:
$l13 = (namespace\__loadF64($l9 + 336));
$l5 = (namespace\__loadF64($l9 + 328));
goto B24;
B25:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B20; }
$l13 = 0.0;
$l11 = ((namespace\__loadI32($l1 + 256)) + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l4 & 255) ? $l5 : (0.0);
F142::run(($l9 + 296) & 0xFFFFFFFF, $l11, $l14);
F143::run(($l9 + 264) & 0xFFFFFFFF, $l11);
F507::run(($l9 + 328) & 0xFFFFFFFF, $l11, $l14);
$l15 = (namespace\__loadF64($l9 + 304));
$l16 = (namespace\__loadF64($l9 + 320));
$l14 = 0.0;
$l17 = (namespace\__loadF64($l9 + 352));
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B83; }
$l14 = $l17;
if ((($l17 != (0.0)))) { goto B83; }
$l14 = 0.0;
B83:
$l18 = $l16 + $l15;
$l17 = (namespace\__loadF64($l9 + 288));
$l19 = (namespace\__loadF64($l9 + 336));
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B96; }
$l13 = $l19;
if ((($l19 != (0.0)))) { goto B96; }
$l13 = 0.0;
B96:
$l19 = $l18 + $l17;
$l18 = (namespace\__loadF64($l9 + 272));
if (((($l4 & 255) === 0))) { goto B110; }
namespace\f508(($l9 + 72) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l5);
$l20 = (int)(((namespace\__loadI64($l9 + 72)) === 1));
$l10 = (namespace\__loadI64($l9 + 80));
goto B109;
B110:
$l20 = 1;
if ((((namespace\__loadI328U($l11 + 1512)) === 1))) { goto B121; }
$l20 = 0;
$l10 = 0;
goto B109;
B121:
$l10 = (namespace\__loadI64($l11 + 1496));
B109:
$l19 = $l19 + $l18;
$l14 = $l14 + $l13;
if ((((namespace\__loadI328U($l3 + 49)) !== 1))) { goto B22; }
if ((((namespace\__loadI328U($l3 + 50)) !== 1))) { goto B139; }
namespace\__storeI32($l9 + 140, 0);
$l12 = (namespace\__loadI64($l6 + 16));
$l3 = (int)(($l12 === 0));
namespace\__storeI64($l9 + 152, ($l3) ? 0 : -5764607523034234880);
$t41 = namespace\__loadI32($l6);
$l1 = (int)(($l12 < -6917529027641081856));
namespace\__storeI32($l9 + 136, ($l1) ? $l6 : $t41);
$t42 = namespace\__loadI64($l6 + 8);
namespace\__storeI64($l9 + 144, ($l1) ? (((($l12 >> 56) & 255)) & 31) : $t42);
if ((($l3 === 0))) { goto B138; }
goto B137;
B139:
namespace\__storeI32($l9 + 140, 0);
$l12 = (namespace\__loadI64($l7 + 16));
$l3 = (int)(($l12 === 0));
namespace\__storeI64($l9 + 152, ($l3) ? 0 : -5764607523034234880);
$t45 = namespace\__loadI32($l7);
$l1 = (int)(($l12 < -6917529027641081856));
namespace\__storeI32($l9 + 136, ($l1) ? $l7 : $t45);
$t46 = namespace\__loadI64($l7 + 8);
namespace\__storeI64($l9 + 144, ($l1) ? (((($l12 >> 56) & 255)) & 31) : $t46);
if (($l3)) { goto B137; }
B138:
namespace\f73(($l9 + 136) & 0xFFFFFFFF);
B137:
namespace\__storeI64($l9 + 256, (namespace\__loadI64($l9 + 152)));
namespace\__storeI64($l9 + 248, (namespace\__loadI64($l9 + 144)));
namespace\__storeI64($l9 + 240, (namespace\__loadI64($l9 + 136)));
if (((($l4 & 255) === 0))) { goto B181; }
$l12 = (namespace\__loadI64($l9 + 152));
$t53 = namespace\__loadI64($l9 + 144);
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t53) === 0))) { goto B180; }
F1541::run(($l9 + 200) & 0xFFFFFFFF, $l2, ($l9 + 240) & 0xFFFFFFFF, $l11);
if ((((namespace\__loadI64($l9 + 256)) < 1))) { goto B179; }
namespace\f64(($l9 + 240) & 0xFFFFFFFF);
goto B179;
B181:
F1618::run(($l9 + 328) & 0xFFFFFFFF, $l2, $l11, ($l9 + 240) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 256)) < 1))) { goto B197; }
namespace\f64(($l9 + 240) & 0xFFFFFFFF);
B197:
$l13 = (namespace\__loadF64($l9 + 336));
$l5 = (namespace\__loadF64($l9 + 328));
goto B178;
B180:
if ((((namespace\__loadI64($l9 + 256)) < 1))) { goto B209; }
namespace\f64(($l9 + 240) & 0xFFFFFFFF);
B209:
namespace\__fill($__bloodpdfEngineM, ($l9 + 200) & 0xFFFFFFFF, 0, 40);
B179:
namespace\f508(($l9 + 56) & 0xFFFFFFFF, ($l11 + 1448) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l9 + 56)) !== 1))) { goto B218; }
$t65 = namespace\__loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t66 = namespace\__loadI64($l9 + 64);
$t67 = F509::run($t65, \unpack('e', \pack('q', $t66))[1], $l15, $l16, $l18, $l17);
$l5 = $l14 + ($l19 + $t67);
$l13 = $l5;
goto B178;
B218:
$t68 = namespace\__loadF64($l9 + 208);
$l13 = $l14 + ($l19 + $t68);
$t69 = namespace\__loadF64($l9 + 200);
$l5 = $l14 + ($l19 + $t69);
B178:
if (($l20)) { goto B23; }
B24:
$l14 = $l5;
goto B17;
B23:
$t72 = F509::run((namespace\__loadI328U((($l11 + 3037) & 0xFFFFFFFF))), \unpack('e', \pack('q', $l10))[1], $l15, $l16, $l18, $l17);
$l14 = $l14 + ($l19 + $t72);
goto B17;
B22:
$t73 = namespace\__loadI32($l3 + 40);
F942::run(($l9 + 160) & 0xFFFFFFFF, $l1, $l2, $t73, $l8);
if ((($l20 === 0))) { goto B247; }
$t76 = F509::run((namespace\__loadI328U((($l11 + 3037) & 0xFFFFFFFF))), \unpack('e', \pack('q', $l10))[1], $l15, $l16, $l18, $l17);
$l14 = $l14 + ($l19 + $t76);
goto B18;
B247:
if (((((F923::run($l11)) & 1) === 0))) { goto B19; }
$l3 = (namespace\__loadI328U((($l11 + 1464) & 0xFFFFFFFF)));
$t80 = $l3;
if ($t80 === 0) { goto B258; } elseif ($t80 === 1) { goto B259; } elseif ($t80 === 2) { goto B258; } else { goto B259; }
B259:
if ((($l3 !== 3))) { goto B19; }
if ((((namespace\__loadF64((($l11 + 1456) & 0xFFFFFFFF))) == (0.0)))) { goto B19; }
B258:
$l14 = $l19 + $l14;
goto B18;
B21:
namespace\f48(1525738678, 5);
namespace\__trap();
B20:
namespace\f48(1525738678, 35);
namespace\__trap();
B19:
$l14 = (namespace\__loadF64($l9 + 160));
B18:
$l13 = (namespace\__loadF64($l9 + 168));
$l5 = (namespace\__loadF64($l9 + 160));
B17:
namespace\__storeF64($l0 + 16, $l14);
namespace\__storeF64($l0 + 8, $l13);
namespace\__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l9 + 368) & 0xFFFFFFFF;
}
}

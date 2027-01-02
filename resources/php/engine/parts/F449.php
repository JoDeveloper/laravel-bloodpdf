<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F449 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l16 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l0 + 2912)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l0 + 2920)));
$l17 = (namespace\__loadI64($l0 + 2928));
namespace\__storeI64($l16 + 24, $l17);
$l18 = (namespace\__loadI32($l0 + 3448));
if ((($l17 > 0))) { goto B24; }
if ((($l17 !== -5764607523034234880))) { goto B23; }
B24:
namespace\f115(($l16 + 8) & 0xFFFFFFFF);
B23:
$l19 = (namespace\__loadF64($l0 + 3392));
$l20 = (namespace\__loadI328U($l0 + 3497));
$l21 = (namespace\__loadI328U($l0 + 3496));
$l22 = (namespace\__loadI328U($l0 + 3493));
$l23 = (namespace\__loadI328U($l0 + 3494));
$l24 = (namespace\__loadF64($l0 + 3368));
if (((F451::run($l0, $l10, $l4, $l5, $l7)) & 1)) { goto B44; }
$l8 = $l5 - $l8;
$l4 = (namespace\__loadI328U($l0 + 3494));
if ((($l4 === 1))) { goto B49; }
if (((F452::run($l7)) & 1)) { goto B49; }
$t18 = namespace\f440($l0);
if (((((int)(($l8 > ($t18 + (0.02))))) === 0))) { goto B57; }
F453::run($l0);
goto B44;
B57:
if (((((int)(($l8 > (0.0)))) === 0))) { goto B64; }
$t21 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l8 + $t21);
goto B44;
B64:
if (((((int)(($l8 < (0.0)))) === 0))) { goto B44; }
$l25 = (namespace\__loadF64($l0 + 3368));
$l26 = $l8 + $l25;
$l8 = 0.0;
if (((((int)(($l25 < (0.0)))) === 0))) { goto B78; }
$l8 = $l26;
goto B77;
B78:
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B77; }
$l8 = $l26;
if ((($l26 != (0.0)))) { goto B77; }
$l8 = 0.0;
B77:
namespace\__storeF64($l0 + 3368, $l8);
goto B44;
B49:
if (((($l9 & 1) === 0))) { goto B44; }
if (((namespace\__loadI32($l0 + 3448)))) { goto B44; }
if (((((int)(($l8 > (0.0)))) === 0))) { goto B44; }
if ((($l4 === 0))) { goto B44; }
$t32 = namespace\f440($l0);
if (((((int)(($l8 <= $t32))) === 0))) { goto B44; }
$t34 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l8 + $t34);
B44:
$l7 = ((namespace\__loadI32($l0 + 3472)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B113; }
namespace\__storeI32($l0 + 3472, $l7);
$l7 = ((namespace\__loadI32($l0 + 3460)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B112; }
namespace\__storeI328($l0 + 3497, 1);
namespace\__storeI32($l0 + 3460, $l7);
F441::run($l0, $l1, $l2, $l11, $l12, $l13, $l14, $l15);
namespace\__storeF64($l0 + 3392, $l19);
namespace\__storeI328($l0 + 3497, $l20);
$l7 = (namespace\__loadI32($l0 + 3460));
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l4 > $l7))) { goto B111; }
namespace\__storeI32($l0 + 3460, $l4);
$l5 = $l5 + $l6;
$l2 = (namespace\__loadF64($l0 + 3368));
$l7 = (namespace\__loadI32($l0 + 3448));
$t43 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t43 === 0) { goto B141; } elseif ($t43 === 1) { goto B140; } else { goto B139; }
B141:
$l4 = (namespace\__loadI328U($l10 + 40));
if ((($l4 !== 1))) { goto B146; }
$l14 = (namespace\__loadI32($l10 + 32));
if ((($l7 > $l14))) { goto B146; }
if ((($l7 !== $l14))) { goto B145; }
$t49 = namespace\__loadF64($l10);
if (((((int)(($l2 > $t49))) === 0))) { goto B145; }
B146:
namespace\__storeF64($l10, $l2);
namespace\__storeI32($l10 + 32, $l7);
B145:
if ((($l4 === 0))) { goto B165; }
$t52 = namespace\__loadF64($l10 + 8);
if (((((int)(($l5 > $t52))) === 0))) { goto B164; }
B165:
namespace\__storeF64($l10 + 8, $l5);
B164:
namespace\__storeI328($l10 + 40, 1);
goto B139;
B140:
$l4 = (namespace\__loadI328U($l10 + 41));
if ((($l4 !== 1))) { goto B178; }
$l14 = (namespace\__loadI32($l10 + 36));
if ((($l7 > $l14))) { goto B178; }
if ((($l7 !== $l14))) { goto B177; }
$t59 = namespace\__loadF64($l10 + 16);
if (((((int)(($l2 > $t59))) === 0))) { goto B177; }
B178:
namespace\__storeF64($l10 + 16, $l2);
namespace\__storeI32($l10 + 36, $l7);
B177:
if ((($l4 === 0))) { goto B197; }
$t62 = namespace\__loadF64($l10 + 24);
if (((((int)(($l5 > $t62))) === 0))) { goto B196; }
B197:
namespace\__storeF64($l10 + 24, $l5);
B196:
namespace\__storeI328($l10 + 41, 1);
B139:
$l10 = ($l0 + 2912) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 3448, $l18);
if ((((namespace\__loadI64($l0 + 2928)) < 1))) { goto B210; }
namespace\f64($l10);
B210:
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l16 + 24)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l16 + 16)));
namespace\__storeI64($l10, (namespace\__loadI64($l16 + 8)));
namespace\__storeF64($l0 + 3368, $l24);
$l10 = 0;
if (((($l23 & 1) === 0))) { goto B224; }
$t70 = namespace\__loadI64($l0 + 2872);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t70 ^ \PHP_INT_MIN)))) { goto B110; }
$l10 = (int)(((namespace\__loadI64((((((namespace\__loadI32($l0 + 2864)) + ((($l18 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))) === 0));
B224:
namespace\__storeI328($l0 + 3496, $l21);
namespace\__storeI328($l0 + 3493, $l22);
namespace\__storeI328($l0 + 3494, $l10);
$l10 = (namespace\__loadI32($l0 + 3472));
$l18 = ($l10 + 4294967295) & 0xFFFFFFFF;
if ((($l18 > $l10))) { goto B109; }
namespace\__storeI32($l0 + 3472, $l18);
$__bloodpdfEngineG0 = ($l16 + 32) & 0xFFFFFFFF;
return;
B113:
namespace\f45(1507965215, 122);
namespace\__trap();
B112:
namespace\f45(1507965215, 129);
namespace\__trap();
B111:
namespace\f45(1507965215, 155);
namespace\__trap();
B110:
namespace\f48(1507965215, 186);
namespace\__trap();
B109:
namespace\f45(1507965215, 204);
namespace\__trap();
}
}

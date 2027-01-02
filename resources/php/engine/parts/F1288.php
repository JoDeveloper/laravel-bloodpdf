<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1288 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l14 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
$t0 = namespace\__loadI64($l1 + 2432);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B13; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B13:
$t4 = namespace\__loadI64($l1 + 736);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B24; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l15 + 1632) & 0xFFFFFFFF))))) { goto B29; }
$l16 = 0.0;
goto B28;
B29:
$l16 = (namespace\f245(($l15 + 1616) & 0xFFFFFFFF, $l5));
B28:
if (((($l7 & 1) === 0))) { goto B41; }
if ((($l8 > $l16))) { goto B23; }
if ((($l16 != $l16))) { goto B23; }
$l17 = $l16;
if ((($l8 != $l16))) { goto B22; }
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
goto B22;
B41:
$l16 = ($l10 & 1) ? $l16 : (0.0);
goto B21;
B24:
namespace\f48(132072412, 6);
namespace\__trap();
B23:
$l17 = $l8;
B22:
if ((($l9 < $l16))) { goto B62; }
if ((($l16 != $l16))) { goto B62; }
if ((($l9 == $l16))) { goto B67; }
$l9 = $l16;
goto B62;
B67:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B62:
$l16 = $l17 + $l9;
B21:
$l7 = ($l0 + 24) & 0xFFFFFFFF;
$t17 = namespace\__loadI328U($l15 + 3112);
$l18 = $l6 + $l16;
$l17 = (F1002::run($l12, $l13, $t17, $l18));
if (((((F1231::run($l1, $l2, $l3)) & 1) === 0))) { goto B84; }
F1003::run(($l14 + 8) & 0xFFFFFFFF, $l12, $l13, $l4, $l5, $l17, $l17 + (0.01));
$t21 = namespace\__loadF64($l14 + 16);
$l16 = (namespace\__loadF64($l14 + 8));
$l9 = $t21 - $l16;
if (((((int)(($l9 > (0.001)))) === 0))) { goto B89; }
if (((((int)(($l9 < $l5))) === 0))) { goto B89; }
F1233::run(($l14 + 96) & 0xFFFFFFFF, $l1, $l2);
if (((namespace\__loadI328U($l14 + 96)))) { goto B89; }
namespace\__zero24($l7);
$l16 = $l16 - $l4;
$l5 = $l9;
goto B82;
B89:
namespace\__zero24($l7);
goto B83;
B84:
if (((($l11 & 1) === 0))) { goto B117; }
F138::run(($l14 + 272) & 0xFFFFFFFF, $l15, $l5);
F139::run(($l14 + 240) & 0xFFFFFFFF, $l15);
F561::run(($l14 + 208) & 0xFFFFFFFF, $l15, $l5);
namespace\f562(($l14 + 24) & 0xFFFFFFFF, ($l15 + 1472) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l14 + 24)) !== 1))) { goto B125; }
$t30 = namespace\__loadI328U((($l15 + 3061) & 0xFFFFFFFF));
$t31 = namespace\__loadI64($l14 + 32);
$l16 = (namespace\__loadF64($l14 + 280));
$l9 = (namespace\__loadF64($l14 + 296));
$l8 = (namespace\__loadF64($l14 + 248));
$l19 = (namespace\__loadF64($l14 + 264));
$t36 = F563::run($t30, \unpack('e', \pack('q', $t31))[1], $l16, $l9, $l8, $l19);
$l16 = ((((F564::run($l15, $t36, $l5, $l16, $l9, $l8, $l19)) + $l9) + $l16) + $l19) + $l8;
$l1 = (namespace\__loadI328U((($l15 + 1656) & 0xFFFFFFFF)));
goto B124;
B125:
$l20 = 0.0;
$t39 = namespace\__loadF64($l14 + 232);
$t40 = namespace\__loadI328U((($l15 + 1704) & 0xFFFFFFFF));
$t41 = namespace\__loadF64($l14 + 216);
$l1 = (namespace\__loadI328U((($l15 + 1656) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64($l14 + 296));
$l9 = (namespace\__loadF64($l14 + 280));
$l8 = (namespace\__loadF64($l14 + 264));
$l19 = (namespace\__loadF64($l14 + 248));
$l21 = ((((($l5 - (($t40) ? $t39 : (0.0))) - (($l1) ? $t41 : (0.0))) - $l16) - $l9) - $l8) - $l19;
if (((((int)(($l21 >= (0.0)))) === 0))) { goto B147; }
$l20 = $l21;
if ((($l21 != (0.0)))) { goto B147; }
$l20 = 0.0;
B147:
$l16 = ((((F564::run($l15, $l20, $l5, $l9, $l16, $l19, $l8)) + $l16) + $l9) + $l8) + $l19;
B124:
if (($l1 & 255)) { goto B116; }
$l8 = 0.0;
$l9 = $l5 - $l16;
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B175; }
$l8 = $l9;
if ((($l9 != (0.0)))) { goto B175; }
$l8 = 0.0;
B175:
if (((namespace\__loadI328U((($l15 + 1704) & 0xFFFFFFFF))))) { goto B184; }
$l9 = $l8 * (0.5);
goto B115;
B184:
$l9 = 0.0;
$t55 = namespace\__loadF64($l14 + 232);
$l8 = $l8 - $t55;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B115; }
$l9 = $l8;
if ((($l8 != (0.0)))) { goto B115; }
$l9 = 0.0;
goto B115;
B117:
if ((((namespace\__loadI328U((($l15 + 1704) & 0xFFFFFFFF))) === 0))) { goto B203; }
$l16 = (namespace\f245(($l15 + 1688) & 0xFFFFFFFF, $l5));
goto B202;
B203:
namespace\f562(($l14 + 40) & 0xFFFFFFFF, ($l15 + 1472) & 0xFFFFFFFF, $l5);
$l16 = 0.0;
if ((((namespace\__loadI64($l14 + 40)) !== 1))) { goto B202; }
$l22 = (namespace\__loadI64($l14 + 48));
F138::run(($l14 + 176) & 0xFFFFFFFF, $l15, $l5);
F139::run(($l14 + 144) & 0xFFFFFFFF, $l15);
$l20 = 0.0;
$t64 = namespace\__loadI328U((($l15 + 3061) & 0xFFFFFFFF));
$l16 = (namespace\__loadF64($l14 + 184));
$l9 = (namespace\__loadF64($l14 + 200));
$l8 = (namespace\__loadF64($l14 + 152));
$l19 = (namespace\__loadF64($l14 + 168));
$t69 = F563::run($t64, \unpack('e', \pack('q', $l22))[1], $l16, $l9, $l8, $l19);
$t70 = F564::run($l15, $t69, $l5, $l16, $l9, $l8, $l19);
$l16 = $l5 - (((($t70 + $l9) + $l16) + $l19) + $l8);
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B221; }
$l20 = $l16;
if ((($l16 != (0.0)))) { goto B221; }
$l20 = 0.0;
B221:
if (((namespace\__loadI328U((($l15 + 1656) & 0xFFFFFFFF))))) { goto B241; }
$l16 = $l20 * (0.5);
goto B202;
B241:
$l16 = 0.0;
$t75 = namespace\f245(($l15 + 1640) & 0xFFFFFFFF, $l5);
$l9 = $l20 - $t75;
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B202; }
$l16 = $l9;
if ((($l9 != (0.0)))) { goto B202; }
$l16 = 0.0;
B202:
$l4 = $l4 + $l16;
goto B114;
B116:
$l9 = (namespace\__loadF64($l14 + 216));
B115:
$l4 = (($l4 + $l5) - $l9) - $l16;
B114:
namespace\__zero24($l14 + 120);
$l8 = $l17 + (0.1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B270; }
$l16 = (namespace\__loadF64((($l12 + 8) & 0xFFFFFFFF)));
$l9 = (namespace\__loadF64((($l12 + 24) & 0xFFFFFFFF)));
if (((((int)((($l16 + $l9) > $l8))) === 0))) { goto B275; }
namespace\__storeF64($l14 + 80, $l9);
namespace\__storeF64($l14 + 64, $l16 - $l17);
namespace\__storeI328($l14 + 88, (namespace\__loadI328U((($l12 + 32) & 0xFFFFFFFF))));
namespace\__storeF64($l14 + 72, (namespace\__loadF64((($l12 + 16) & 0xFFFFFFFF))));
namespace\__storeF64($l14 + 56, (namespace\__loadF64($l12)) - $l4);
F1004::run(($l14 + 120) & 0xFFFFFFFF, ($l14 + 56) & 0xFFFFFFFF);
B275:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
B270:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l14 + 136)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l14 + 128)));
namespace\__storeI64($l7, (namespace\__loadI64($l14 + 120)));
B83:
$l16 = 0.0;
B82:
namespace\__storeF64($l0 + 8, $l16);
namespace\__storeF64($l0, $l5);
namespace\__storeF64($l0 + 16, $l6 + ($l17 - $l18));
$__bloodpdfEngineG0 = ($l14 + 304) & 0xFFFFFFFF;
}
}

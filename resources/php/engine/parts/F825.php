<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F825 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l4 = (namespace\__loadI64($l0 + 1568));
$l5 = (namespace\__loadI32($l1 + 84));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
$l6 = (namespace\__loadI32($l0 + 1560));
$l7 = ($l6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U((($l7 + 3084) & 0xFFFFFFFF)));
$l8 = (F776::run($l0, $l1));
if ((($l3 > 7))) { goto B18; }
if ((($l8 === 0))) { goto B18; }
$l9 = (namespace\__loadI328U($l1 + 102));
if (((F639::run($l9)) & 1)) { goto B18; }
if (((($l5 & 255) !== 2))) { goto B43; }
if (((($l2 & 1) === 0))) { goto B15; }
B43:
$l10 = (namespace\__loadI64($l0 + 2280));
$l5 = (namespace\__loadI32($l1 + 88));
$l11 = $l5;
if (((($l9 & 255) !== 6))) { goto B19; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B56; }
$l12 = (namespace\__loadI32($l0 + 2272));
$l5 = ($l12 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t18 = namespace\__loadF64($l5 + 32);
$t19 = namespace\__loadF64($l5 + 64);
$l13 = $t18 + $t19;
$l14 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = ($l4 & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l1 + 40));
$l15 = 0.0;
$l2 = 0;
$l3 = 0;
$l16 = 0.0;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B83; }
$l5 = ((namespace\__loadI32($l1 + 32)) + $l3) & 0xFFFFFFFF;
$t24 = ((namespace\__loadI328U((($l5 + 102) & 0xFFFFFFFF))) + 4294967289) & 0xFFFFFFFF;
if ($t24 === 0) { goto B89; } elseif ($t24 === 1) { goto B88; } elseif ($t24 === 2) { goto B76; } elseif ($t24 === 3) { goto B87; } else { goto B86; }
B89:
$t25 = namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF));
$l16 = $l16 + $t25;
goto B76;
B88:
if (($l2 & 1)) { goto B77; }
if (((((int)(((namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF))) === 0))) === 0))) { goto B102; }
$l2 = 0;
goto B76;
B102:
$l5 = (namespace\__loadI32((($l5 + 32) & 0xFFFFFFFF)));
if (((((F818::run($l5)) & 1) === 0))) { goto B78; }
if ((((namespace\__loadI64($l5 + 40)) !== 1))) { goto B78; }
$l7 = (namespace\__loadI32($l5 + 32));
if ((((namespace\__loadI64((($l7 + 40) & 0xFFFFFFFF))) === 0))) { goto B78; }
$l2 = 1;
$l15 = (namespace\__loadF64($l5 + 24));
$l18 = (F825::run($l0, $l7, 1, $l14));
if ((($l15 < $l18))) { goto B76; }
if ((($l18 != $l18))) { goto B76; }
if ((($l15 == $l18))) { goto B131; }
$l15 = $l18;
goto B76;
B131:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
goto B76;
B87:
if (($l2 & 1)) { goto B77; }
if (((((F818::run($l5)) & 1) === 0))) { goto B79; }
if ((((namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF))) !== 1))) { goto B79; }
$l7 = (namespace\__loadI32((($l5 + 32) & 0xFFFFFFFF)));
if ((((namespace\__loadI64((($l7 + 40) & 0xFFFFFFFF))) === 0))) { goto B79; }
$l2 = 1;
$l15 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
$l18 = (F825::run($l0, $l7, 1, $l14));
if ((($l15 < $l18))) { goto B76; }
if ((($l18 != $l18))) { goto B76; }
if ((($l15 == $l18))) { goto B162; }
$l15 = $l18;
goto B76;
B162:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
goto B76;
B86:
$l7 = (namespace\__loadI32((($l5 + 84) & 0xFFFFFFFF)));
if ((($l7 >= $l9))) { goto B82; }
if (((namespace\__loadI328U((((($l6 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF))))) { goto B76; }
$l7 = (namespace\__loadI32((($l5 + 88) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B81; }
$l7 = ($l12 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t61 = namespace\__loadF64($l7);
$t62 = namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF));
$t63 = namespace\__loadF64($l7 + 16);
$l17 = (($l17 + $t61) + $t62) + $t63;
goto B76;
B83:
$l18 = (namespace\__loadF64($l1 + 24));
$l16 = $l15 + ($l16 + ($l13 + $l17));
if (((((int)(($l16 > (0.0)))) === 0))) { goto B16; }
if ((($l16 < $l18))) { goto B80; }
if ((($l18 != $l18))) { goto B80; }
if ((($l16 != $l18))) { goto B16; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
return $s0;
B82:
namespace\f48(1915250503, 216);
namespace\__trap();
B81:
namespace\f48(1915250503, 226);
namespace\__trap();
B80:
$s0 = $l16;
return $s0;
B79:
$l15 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
goto B77;
B78:
$l15 = (namespace\__loadF64($l5 + 24));
B77:
$l2 = 1;
B76:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
B56:
namespace\f48(1915250503, 55);
namespace\__trap();
B20:
namespace\f48(1915250503, 5);
namespace\__trap();
B19:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B236; }
$l6 = (namespace\__loadI32($l0 + 2272));
$l5 = ($l6 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t73 = namespace\__loadF64($l5 + 32);
$t74 = namespace\__loadF64($l5 + 64);
$l16 = $t73 + $t74;
$t75 = namespace\__loadF64($l5 + 48);
$t76 = namespace\__loadF64($l5 + 80);
$t77 = namespace\__loadI328U((($l7 + 3085) & 0xFFFFFFFF));
$l18 = $l16 + (($t77) ? ($t75 + $t76) : (0.0));
if (((((F683::run($l1, $l8)) & 1) === 0))) { goto B249; }
$l3 = (namespace\__loadI32((($l7 + 2996) & 0xFFFFFFFF)));
$l4 = ((($l3 > 1)) ? $l3 : 1);
if ((!(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B232; }
$l8 = (namespace\__loadI64($l1 + 40));
$l16 = 0.0;
$l3 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B262; }
if ((($l8 === 0))) { goto B235; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$t86 = namespace\__loadF64((((namespace\__loadI32($l1 + 32)) + $l3) & 0xFFFFFFFF));
$l16 = $l16 + $t86;
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
B262:
$s0 = $l18 + $l16;
return $s0;
B249:
if ((((namespace\__loadI64($l1 + 40)) === 0))) { goto B234; }
$l5 = (namespace\__loadI32($l1 + 32));
if (((($l2 & 1) === 0))) { goto B287; }
$l1 = (namespace\__loadI32($l5 + 88));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B233; }
$l16 = (namespace\__loadF64((($l6 + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
goto B286;
B287:
$t94 = namespace\__loadF64($l5 + 8);
$t95 = namespace\__loadF64($l1 + 8);
$l16 = $t94 - ($l16 + $t95);
B286:
$t96 = F825::run($l0, $l5, 0, ($l3 + 1) & 0xFFFFFFFF);
$s0 = ($l18 + $l16) + $t96;
return $s0;
B236:
namespace\f48(1915250503, 272);
namespace\__trap();
B235:
namespace\f48(1915250503, 345);
namespace\__trap();
B234:
namespace\f48(1915250503, 357);
namespace\__trap();
B233:
namespace\f48(1915250503, 364);
namespace\__trap();
B232:
if (((($l2 & 1) === 0))) { goto B15; }
goto B17;
B18:
if (((($l2 & 1) === 0))) { goto B15; }
if ((((namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF))) === 0))) { goto B15; }
B17:
$l18 = (F824::run($l0, $l1));
B16:
$s0 = $l18;
return $s0;
B15:
return (namespace\__loadF64($l1 + 24));
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F657 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l3 = 16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = 0;
if ((($l3 === 0))) { goto B10; }
$l5 = (namespace\__loadI328U($l0 + 102));
if (((F639::run($l5)) & 1)) { goto B10; }
$t4 = namespace\__loadI64($l1 + 264);
$l6 = (namespace\__loadI32($l0 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B9; }
$l6 = ((namespace\__loadI32($l1 + 256)) + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6 + 3084)) === 2))) { goto B10; }
if (((F169::run($l6)) & 1)) { goto B10; }
if ((((namespace\__loadI64((($l6 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B10; }
if (((F605::run($l6)) & 1)) { goto B10; }
if ((((namespace\__loadF64($l6 + 2792)) < (0.999)))) { goto B10; }
if ((((namespace\__loadI328U($l6 + 3038)) === 0))) { goto B43; }
if (((F632::run($l0, $l1, ($l6 + 2336) & 0xFFFFFFFF)) & 1)) { goto B10; }
B43:
$l4 = 1;
$l7 = (namespace\__loadI64($l0 + 40));
if ((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B10; }
if ((($l7 !== 1))) { goto B56; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l0 = (namespace\__loadI32($l0 + 32));
continue 1;
B56:
break;
}
if (($l5 & 255)) { goto B66; }
if ((((namespace\__loadI3216U($l0 + 100)) === 0))) { goto B10; }
if ((((namespace\__loadI328U($l6 + 3050)) !== 1))) { goto B73; }
$t31 = namespace\__loadF64($l6 + 2808);
$t32 = namespace\__loadF64($l6 + 2816);
$l8 = $t31 * $t32;
goto B72;
B73:
$l8 = (namespace\__loadF64($l6 + 2816));
B72:
$t34 = namespace\__loadI64($l2 + 136);
$l6 = (namespace\__loadI32($l0 + 88));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B8; }
$l4 = 1;
$t37 = namespace\__loadF64($l0 + 24);
$l6 = ((namespace\__loadI32($l2 + 128)) + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t39 = namespace\__loadF64($l6 + 48);
$t40 = namespace\__loadF64($l6 + 80);
$t41 = namespace\__loadF64($l6 + 32);
$t42 = namespace\__loadF64($l6 + 64);
if ((($t37 > (($t39 + ($t40 + ($l8 + ($t41 + $t42)))) + (0.5))))) { goto B10; }
B66:
$l4 = 0;
B10:
$s0 = $l4;
return $s0;
B9:
namespace\f48(2034518449, 13);
namespace\__trap();
B8:
namespace\f48(2034518449, 108);
namespace\__trap();
}
}

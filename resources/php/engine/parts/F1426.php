<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1426 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l5 = $l4 & 1;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
if ((($l4 === 0))) { goto B11; }
if ((($l5 === 0))) { goto B17; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
$t5 = ((namespace\__loadI328U((($l0 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF))) + 4294967289) & 0xFFFFFFFF;
if ($t5 === 0) { goto B16; } elseif ($t5 === 1) { goto B8; } else { goto B6; }
B17:
if (((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B10; }
namespace\f48(538424960, 33);
namespace\__trap();
B16:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if (($l4)) { goto B6; }
namespace\f45(538424960, 23);
namespace\__trap();
B11:
$s0 = $l2;
return $s0;
B10:
$t9 = ((namespace\__loadI328U((($l0 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF))) + 4294967291) & 0xFFFFFFFF;
if ($t9 === 0) { goto B7; } elseif ($t9 === 1) { goto B8; } else { goto B6; }
B9:
namespace\f48(538424960, 18);
namespace\__trap();
B8:
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
goto B6;
B7:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if (($l4)) { goto B6; }
namespace\f45(538424960, 38);
namespace\__trap();
B6:
$l2 = namespace\__add64($l2, (((int)(($l4 !== 0)))));
continue 1;
}
return $s0;
}
}

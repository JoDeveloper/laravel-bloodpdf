<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1237 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l2))) { goto B8; }
$l2 = $l1;
goto B5;
B8:
$t2 = ((namespace\__loadI328U($l0)) + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { goto B16; } elseif ($t2 === 1) { goto B5; } elseif ($t2 === 2) { goto B5; } elseif ($t2 === 3) { goto B5; } elseif ($t2 === 4) { goto B14; } elseif ($t2 === 5) { goto B15; } elseif ($t2 === 6) { goto B14; } else { goto B5; }
B16:
if ((((namespace\__loadI328U((($l0 + 32) & 0xFFFFFFFF))) !== 1))) { goto B5; }
goto B14;
B15:
$l3 = (F1435::run((namespace\__loadI32((($l0 + 8) & 0xFFFFFFFF)))));
if ((((namespace\__loadF64($l3 + 96)) > (0.0)))) { goto B5; }
if ((((namespace\__loadF64($l3 + 112)) > (0.0)))) { goto B5; }
if ((((namespace\__loadF64($l3 + 104)) != (0.0)))) { goto B5; }
if ((((namespace\__loadF64($l3 + 120)) != (0.0)))) { goto B5; }
B14:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l0 = ($l0 + 352) & 0xFFFFFFFF;
continue 1;
}
B5:
return (int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}

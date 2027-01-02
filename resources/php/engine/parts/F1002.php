<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1002 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l2 = $l2 & 255;
if ((($l2 === 0))) { goto B5; }
$l4 = 0;
$l5 = ($l2 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l0 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l4))) { goto B5; }
$t2 = $l5;
if ($t2 === 0) { goto B20; } elseif ($t2 === 1) { goto B21; } elseif ($t2 === 2) { goto B19; } else { goto B18; }
B21:
if ((((namespace\__loadI328U((($l2 + 32) & 0xFFFFFFFF))) === 2))) { goto B19; }
goto B18;
B20:
if ((((namespace\__loadI328U((($l2 + 32) & 0xFFFFFFFF))) !== 1))) { goto B18; }
B19:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$t7 = namespace\__loadF64($l2 + 8);
$t8 = namespace\__loadF64($l2 + 24);
$l6 = $t7 + $t8;
if ((($l3 > $l6))) { continue 2; }
if ((($l6 != $l6))) { continue 2; }
$l3 = (($l3 == $l6)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l6;
continue 2;
B18:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l2 = ($l2 + 40) & 0xFFFFFFFF;
continue 1;
}
break;
}
B5:
return $l3;
}
}

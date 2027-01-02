<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F841 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l2 = (namespace\__loadI64($l0 + 40));
$l3 = 0;
$l4 = (namespace\__loadF64($l0 + 24));
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ((namespace\__mul32((($l3 & 0xFFFFFFFF)), 112)) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l3))) { goto B15; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l7 = ((namespace\__loadI32($l0 + 32)) + $l6) & 0xFFFFFFFF;
$l8 = ($l6 + 112) & 0xFFFFFFFF;
$l6 = $l8;
$l9 = (namespace\__loadF64($l7));
if ((($l5 > $l9))) { continue 1; }
$l6 = $l8;
if ((($l9 != $l9))) { continue 1; }
break;
}
$l5 = (($l5 == $l9)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l9;
continue 1;
B15:
break;
}
return (($l5 > ($l4 + (1.0)))) ? ((($l5 <= ($l1 + (0.02)))) ? $l5 : $l4) : $l4;
}
}

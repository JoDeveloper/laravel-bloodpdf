<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1181 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (F455::run($l0));
F1182::run(($l5 + 8) & 0xFFFFFFFF, $l0);
$l7 = (namespace\__loadF64($l5 + 24));
if ((($l6 < $l7))) { goto B8; }
if ((($l7 != $l7))) { goto B8; }
if ((($l6 == $l7))) { goto B15; }
$l6 = $l7;
goto B8;
B15:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
B8:
$l0 = (namespace\__loadI328U($l0 + 3492));
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return (($l6 - $l4) - ((($l1 > (0.0))) ? ($l1 + ($l3 * (namespace\__u64tof($l2)))) : (0.0))) + ((($l4 == (0.0))) ? (($l0) ? $l3 : (0.0)) : (0.0));
}
}

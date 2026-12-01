/* WebDRIMM: checks of the forms in the browser (the server checks them again). */

function popup(url, name) {
  window.open(url, name.replace(/\W/g, '_'),
              'width=480,height=480,toolbar=no,menubar=no,scrollbars=yes,resizable=yes');
  return false;
}

function el(id) { return document.getElementById(id); }

function show(id, visible) {
  var e = el(id);
  if (e) e.className = visible ? '' : 'hidden';
}

function toggleAlphabet() {
  show('alpha', el('alphabet').value === 'Other');
}

function toggleMethod() {
  var m = el('method').value;
  var spline = (m === 'SpM' || m === 'SpH' || m === 'Spl');
  show('deg_field', m !== 'SpH' && m !== 'Spl');
  show('seg_field', spline);
  show('nar_field', m === 'SpH' || m === 'Spl');
  show('size_field', !spline);
}

function isInt(v, min, max) {
  if (!/^[0-9]+$/.test(v)) return false;
  var i = parseInt(v, 10);
  return i >= min && (max === undefined || i <= max);
}

/* Checks the integer of field id; returns an error message or ''. */
function checkInt(id, label, min, max) {
  var e = el(id);
  if (!e) return '';
  if (!isInt(e.value.trim(), min, max)) {
    return label + ' must be an integer' + (max === undefined ? ' >= ' + min : ' between ' + min + ' and ' + max) + '.';
  }
  return '';
}

function report(errors) {
  var msg = errors.filter(function (x) { return x !== ''; });
  if (msg.length > 0) {
    alert(msg.join('\n'));
    return false;
  }
  return true;
}

function checkAlphabet(errors) {
  if (el('alphabet').value === 'Other' && el('alpha_file').value === '') {
    errors.push('Choose your alphabet file.');
  }
}

/* Checkbox id with fields id_in, id_out and possibly id_ws. */
function checkRange(id, label, ws, errors) {
  if (!el(id).checked) return;
  if (ws) errors.push(checkInt(id + '_ws', 'Number of working states (' + label + ')', 1));
  errors.push(checkInt(id + '_in', 'First position (' + label + ')', 0));
  errors.push(checkInt(id + '_out', 'Last position (' + label + ')', 0));
}

function checkModelForm() {
  var errors = [];
  checkAlphabet(errors);
  if (el('config_file').value === '') {
    var m = el('method').value;
    if (el('sequence_file').value === '') errors.push('Choose a sequence file, or a model file.');
    errors.push(checkInt('order', 'Order', 0, 6));
    if (m !== 'SpH' && m !== 'Spl') errors.push(checkInt('degree', 'Degree', 0, 10));
    if (m === 'SpM' || m === 'SpH' || m === 'Spl') errors.push(checkInt('segments', 'Number of segments', 1, 20));
    if (m === 'SpH' || m === 'Spl') errors.push(checkInt('nar', 'Number of allers-retours', 1, 50));
    if (el('size').value.trim() !== '' && m !== 'SpM' && m !== 'SpH' && m !== 'Spl') {
      errors.push(checkInt('size', 'Model size', 1));
    }
  }
  ['l', 'aic', 'bic'].forEach(function (o) {
    if (el(o).checked && el(o + '_file').value === '') errors.push('Choose the sequence file for -' + o + '.');
  });
  checkRange('slaw', 'stationary laws', false, errors);
  checkRange('sdist', 'distributions', false, errors);
  checkRange('R', 'reliability', true, errors);
  checkRange('A', 'availability', true, errors);
  checkRange('M', 'maintainability', true, errors);
  checkRange('lb', 'BMP-failure rate', true, errors);
  checkRange('r', 'RG-failure rate', true, errors);
  if (el('simu').checked) errors.push(checkInt('nbsimu', 'Number of simulated sequences', 1, 100));
  return report(errors);
}

function checkAnalysisForm() {
  var errors = [];
  checkAlphabet(errors);
  if (el('config_file').value === '') errors.push('Choose a model file.');
  var any = false;
  if (el('pvalue').checked) {
    any = true;
    if (!/^[A-Za-z0-9]{1,30}$/.test(el('word').value.trim())) errors.push('Word (p-value): 1 to 30 letters.');
    errors.push(checkInt('occurrences', 'Number of occurrences', 0));
  }
  if (el('wp').checked) {
    any = true;
    if (!/^[A-Za-z0-9]{1,30}$/.test(el('word2').value.trim())) errors.push('Word (probabilities): 1 to 30 letters.');
    errors.push(checkInt('in', 'First position', 0));
    errors.push(checkInt('out', 'Last position', 0));
  }
  if (el('kmer').checked) {
    any = true;
    errors.push(checkInt('length', 'k', 1, 30));
    errors.push(checkInt('in2', 'First position', 0));
    errors.push(checkInt('out2', 'Last position', 0));
    if (el('sequence_file').value === '') errors.push('Choose the sequence file of the k-mers.');
  }
  if (!any) errors.push('Choose at least one analysis.');
  return report(errors);
}

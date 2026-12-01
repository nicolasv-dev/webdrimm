---
title: 'WebDRIMM: a web interface for drifting Markov models'
tags:
  - PHP
  - web interface
  - statistics
  - Markov chains
  - non-homogeneous Markov chains
  - DNA sequences
  - word statistics
authors:
  - name: John Komar
    affiliation: 1
  - name: Arnaud Lefebvre
    affiliation: 2
  - name: Hélène Mayeur
    affiliation: 3
  - name: Nicolas Vergne
    orcid: 0000-0001-5757-074X
    corresponding: true
    affiliation: 4
affiliations:
 - name: CETAPS UR 3832, University of Rouen Normandy, France
   index: 1
 - name: LITIS UR 4108, University of Rouen Normandy, France
   index: 2
 - name: Integrative Biology of Marine Organisms (BIOM), UMR 7232, Sorbonne University, Banyuls-sur-Mer, France
   index: 3
 - name: Laboratory of Mathematics Raphaël Salem (LMRS), UMR CNRS 6085, University of Rouen Normandy, France
   index: 4
date: 1 December 2026
year: 2026
citation_author: Komar et al.
journal: JOSS
bibliography: paper.bib
output: rticles::joss_article
---

# Summary

Drifting Markov models (DMMs) are Markov chains whose transition matrix varies smoothly
along a sequence [@Vergne:2008]. For a sequence $X_0, \ldots, X_n$, the transition matrix at
position $t$ is $\Pi_{t/n}$; for a linear drift between two Markov transition matrices
$\Pi_0$ and $\Pi_1$,

$$\Pi_{\frac{t}{n}} = \left(1 - \frac{t}{n}\right) \Pi_0 + \frac{t}{n} \Pi_1,$$

and more generally $\Pi_{t/n}$ is a polynomial or a spline function of $t/n$. DMMs describe
heterogeneous sequences, such as genomes whose composition changes along the sequence, or
the succession of behaviours of a learner over time, with few parameters.

WebDRIMM is a web interface for DRIMM [@DRIMM], the command-line software, written in C++,
that estimates and uses DMMs. In a web browser, users upload sequences in FASTA format,
estimate a DMM, compute its characteristics (log-likelihood, AIC and BIC, stationary laws and
marginal distributions along the sequence, reliability measures), simulate sequences, and
compute word statistics under the model: the exact p-value of the number of occurrences of a
word, and the probabilities of words at each position. Each result page gives the command
lines that were run, so that an analysis prepared on the web can be reproduced, or scaled up,
with DRIMM on a computer.

# Statement of need

DMMs were introduced for DNA sequences [@Vergne:2008; @Vergne:thesis], where they capture
the drift of the composition that homogeneous Markov chains ignore and that hidden Markov
models reduce to abrupt changes. They are also used for the reliability of systems whose
behaviour drifts over time [@Barbu:2019]. DRIMM implements these models, but it is a
command-line program for Unix-like systems that must be compiled with C++ and Fortran
compilers and the GSL library, and that has many options. These requirements keep
many potential users away: biologists, and researchers of other fields who have sequences of
states (for instance sport scientists studying motor learning), work in web browsers or with
spreadsheets rather than in a terminal.

WebDRIMM gives these users access to DRIMM without installation: forms with the meaningful
choices (alphabet, kind of drift, order, degree, quantities to compute), checks of the
inputs with explicit messages, help pages with examples, and results that can be downloaded.
It can also serve teaching, where students explore the effect of the order, of the degree and of
the kind of drift on a real genome before using the command line.

# State of the field

Software for the statistics of words in homogeneous Markov chains [@Nuel:2005] and the C++
library seq++ [@seqpp:2005] for homogeneous and hidden Markov models are available; none handles a transition matrix that drifts along the
sequence. DMMs are implemented in DRIMM and, for polynomial drifts, in the R package drimmR
[@drimmR]; drifting semi-Markov models are implemented in the R package dsmmR [@dsmmR:2024].
These tools require a programming environment. WebDRIMM is, to our knowledge, the only web
interface to DMMs; it exposes all the models of DRIMM, including the softmax and spline
drifts and the exact p-values of word counts, which are not available elsewhere.

# Software design

WebDRIMM is written in PHP and runs the four programs of DRIMM 2.7 on the server. It has
four pages:

* **Model**: estimation of a DMM from one or several sequences (polynomial drifts `-Poly` and
  `-PolyM`, polynomial drift on the logit scale `-Softmax`, spline drifts `-SpM`, `-SpH` and
  `-Spl`; one model per sequence, the mean of the models, or one model for all the
  sequences), or reloading of a model file; characteristics of the model; simulation
  (program `DRIMM`);
* **Analysis**: for a model file, exact p-value of the number of occurrences of a word
  (`PVALUEdmm`), probability of a word at each position (`PROBAword`), probabilities of the
  k-mers of a sequence (`PROBAlength`);
* **Help** and **Download**: documentation, examples, and the command-line help of the
  installed programs, produced by the programs themselves so that it is always up to date.

Each submission creates a job in a directory with a random identifier; the programs run in
the background with a time limit, and the result page, which can be bookmarked, lists the
output files, shows the p-values in a table, and gives the command lines. Old jobs are
deleted after a configurable number of days. Every value of the forms is checked on the
server (integers within bounds, words made of letters, model files made of numbers, sizes of
the files), every argument is quoted before the programs are run, uploaded files are stored
under fixed names, and the results directory cannot execute scripts.

WebDRIMM has no dependency besides PHP and DRIMM. A script builds DRIMM from its repository
and a Dockerfile builds a complete server; the PHP built-in server is enough for a local use.
End-to-end tests submit the forms to a local server and compare the results with those of
DRIMM, including the p-value of the EcoRI restriction site in the genome of the phage lambda;
they also check that malformed requests are rejected. They are run by the continuous
integration of the repository.

# Example

On the Model page, the user chooses the DNA alphabet, uploads the genome of the
bacteriophage lambda (48,502 nucleotides, provided as example) and asks for a linear DMM
(`Poly`, degree 1) of order 1 with its log-likelihood, AIC and BIC. The result page gives the
command run on the server,

```bash
DRIMM -Poly -s files/sequences.fa -deg 1 -order 1 -L -AIC -BIC -a DNA.alpha -out drimm
```

the log-likelihood ($-66482.59$), AIC and BIC, and the model file `drimm.config_0.out`. On the
Analysis page, this model file and the observed number of occurrences of the EcoRI site
`gaattc` (5) give 16.13 expected occurrences and the p-value $\mathbb{P}(N \leq 5) = 0.0012$:
the site is strongly avoided in the genome, even when the drift of its composition is taken
into account. The result page is shown in \autoref{fig:results}.

![Result page of the Analysis page: command lines run on the server, output file and p-value of the EcoRI site `gaattc` in the phage lambda genome.\label{fig:results}](results.jpg){ width=75% }

Comparing the AIC of models of orders 1 to 3 and degrees 1 to 4 requires a few
submissions of the same form.

# Research impact statement

The first version of WebDRIMM was put online at the University of Rouen Normandy in 2018 and
presented with drimmR at the Journées de Statistique [@WebDRIMM:2018]; it ran DRIMM 2.1 to
2.5 until 2022. Its applications include the modelling of the phage lambda genome and the
analysis of the learning of breaststroke swimming by beginners: the successive swimming cycles of each learner were
labelled by eleven behaviours, and the DMM of these sequences showed the behaviours that
disappear with practice, those that appear and remain, and the exploratory behaviours that
appear transiently during learning [@Sporns:1993]. Version 2 of WebDRIMM, presented here,
runs DRIMM 2.7, which adds the softmax drift, corrects the spline estimators and makes the
p-values of word counts exact for drifting models; it can be installed on any server or
computer.

# AI usage disclosure

Generative AI was used for version 2 of WebDRIMM and for this paper. Claude (Anthropic, model
Claude Opus 5.5, used through Claude Code) helped to adapt the interface to DRIMM 2.7, to
secure the processing of the forms, to write the installation scripts, the tests and the
documentation, and to draft this paper from an earlier manuscript of the authors. Version 1
was developed without generative AI. The authors reviewed, modified and validated all
AI-generated content and made the design decisions; the results of the interface were
checked against those of DRIMM run on the command line.

# Acknowledgements

The authors thank Vlad Stefan Barbu for the reliability measures, and Geoffray Brelurut,
Annthomy Gilles and Victor Mataigne for their contributions to the first version of WebDRIMM
and to drimmR. This work was supported by the RIN projects ASTERICS and Eye-Tracking (Normandy
Region) and by the ANR projects SMILES, NePTUNE and DataLab (co-financed by the European Union
with the European Regional Development Fund and by the Normandy Region).

# References

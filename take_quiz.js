document.addEventListener("DOMContentLoaded", function () {
    // Your existing JS code
  
    // Add CSS styles dynamically
    const style = document.createElement("style");
    style.textContent = `
        #quizContent {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            min-height: 100px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
            width: 100%;
        }

        #quizForm {
            width: 100%;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 40px; /* Space between question and options */
            font-size: 18px;
        }

        .form-group .options {
            display: flex;
            flex-direction: column; /* Stack options vertically */
            gap: 40px; /* Space between options */
        }

        .form-group .options .option {
            display: flex;
            align-items: center;
            font-size: 16px;
            cursor: pointer;
        }

        .form-group .options input[type="radio"] {
            margin-right: 20px; /* Space between radio button and label */
        }

        .form-group .options label {
            margin: 0;
            font-size: 16px;
        }

        .btn {
            padding: 10px 15px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #FF9933;
            color: #fff;
            border: 2px solid #FF9933;
            transition: background-color 0.3s, color 0.2s;
        }

        .btn-primary:hover {
            background-color: #FF6600;
            color: #fff;
        }

        .btn-primary:active {
            background-color: #CC5200;
        }

        .quiz-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 20px;
            height: 100vh;
        }

        #nextQuestionBtn, #submitQuiz {
            margin-top: 40px; /* Space between options and buttons */
        }
    `;
    document.head.appendChild(style);
  
    // Existing JavaScript code
    let currentQuestionIndex = 0;
    let userAnswers = {};
    let questions = [];
  
    function loadQuestions() {
      fetch("./get_questions.php")
        .then((response) => response.json())
        .then((data) => {
          console.log("Fetched data:", data); // Log fetched data
          if (data.success) {
            questions = data.questions;
            if (questions.length > 0) {
              displayQuestion(questions[currentQuestionIndex]);
              document.getElementById("submitQuiz").style.display = "none";
            } else {
              document.getElementById("quizContent").innerHTML =
                "No questions available.";
            }
          } else {
            document.getElementById("quizContent").innerHTML =
              "Error loading questions: " + data.message;
          }
        })
        .catch((error) => {
          console.error("Error fetching questions:", error);
          document.getElementById("quizContent").innerHTML =
            "Error loading questions.";
        });
    }
  
    function displayQuestion(question) {
      const quizContent = document.getElementById("quizContent");
      quizContent.innerHTML = `
              <form id="quizForm">
                  <div class="form-group">
                      <label>${question.question_text}</label>
                      <div class="options">
                          <div class="option">
                              <input type="radio" name="option" value="1" id="option1_${question.id}"> <label for="option1_${question.id}">${question.option1}</label>
                          </div>
                          <div class="option">
                              <input type="radio" name="option" value="2" id="option2_${question.id}"> <label for="option2_${question.id}">${question.option2}</label>
                          </div>
                          <div class="option">
                              <input type="radio" name="option" value="3" id="option3_${question.id}"> <label for="option3_${question.id}">${question.option3}</label>
                          </div>
                          <div class="option">
                              <input type="radio" name="option" value="4" id="option4_${question.id}"> <label for="option4_${question.id}">${question.option4}</label>
                          </div>
                      </div>
                      <button type="button" class="btn btn-primary" id="nextQuestionBtn">Next Question</button>
                      <button type="button" id="submitQuiz" class="btn btn-primary">Submit Quiz</button>
                  </div>
              </form>
          `;
  
      if (currentQuestionIndex === questions.length - 1) {
        document.getElementById("nextQuestionBtn").style.display = "none";
        document.getElementById("submitQuiz").style.display = "block";
      } else {
        document.getElementById("nextQuestionBtn").style.display = "block";
        document.getElementById("submitQuiz").style.display = "none";
      }
    }
  
    function nextQuestion() {
        const selectedOption = document.querySelector('input[name="option"]:checked');
        if (selectedOption) {
            const questionId = questions[currentQuestionIndex].id;
            userAnswers[questionId] = selectedOption.value;
            console.log(`Answer for question ${questionId}:`, selectedOption.value); // Log each answer
            
            // Move to the next question
            currentQuestionIndex++;
            if (currentQuestionIndex < questions.length) {
                displayQuestion(questions[currentQuestionIndex]);
            } else {
                // All questions answered, prompt for submission
                console.log('All questions answered');
                document.getElementById('submitQuiz').style.display = 'block';
                document.getElementById('nextQuestionBtn').style.display = 'none';
            }
        } else {
            console.log('No option selected for question');
        }
    }
    
    function submitQuiz() {
        // Capture the answer for the last question
        const selectedOption = document.querySelector('input[name="option"]:checked');
        if (selectedOption) {
            const questionId = questions[currentQuestionIndex].id;
            userAnswers[questionId] = selectedOption.value;
            console.log(`Final answer for question ${questionId}:`, selectedOption.value); // Log each answer
        }
    
        console.log('Submitting answers:', userAnswers); // Log user answers
        
        fetch('submit_quiz.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ answers: userAnswers })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Quiz successfully completed');
                const result = document.createElement('div');
                result.innerHTML = `Marks Obtained: ${data.totalMarks}`;
                document.getElementById('quizContent').innerHTML = '';
                document.getElementById('quizContent').appendChild(result);
            } else {
                alert('Error submitting quiz: ' + data.message);
            }
        })
        .catch(error => {
            alert('An error occurred while submitting the quiz: ' + error.message);
        });
    }
  
    document
      .getElementById("quizContent")
      .addEventListener("click", function (event) {
        if (event.target && event.target.id === "nextQuestionBtn") {
          nextQuestion();
        } else if (event.target && event.target.id === "submitQuiz") {
          submitQuiz();
        }
      });
  
    loadQuestions();
});
